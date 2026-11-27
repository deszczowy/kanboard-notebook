<?php

namespace Kanboard\Plugin\Notebook\Controller;

use Kanboard\Controller\BaseController;
use Kanboard\Plugin\Notebook\Pagination\UserNotesPagination;

class UserNotesAndTodosController extends BaseController
{
    public function show()
    {
        $userNotesPagination = UserNotesPagination::getInstance($this->container);
        $user = $this->getUser();
        $tags = $this->noteTagModel->getUserTags($user['id']);

        $this->response->html($this->helper->layout->dashboard('Notebook:dashboard/show', array(
            'title' => t('Notes for %s', $this->helper->user->getFullname($user)),
            'user' => $user,
            'paginator' => $userNotesPagination->getUserNotesPaginator($user['id']),
            'tags' => $tags,
            'hasUntagged' => false
        )));
    }

    public function showCreateModal(array $values = array(), array $errors = array())
    {
        $this->response->html($this->template->render('Notebook:note_creation/create', array(
            'values' => $values,
            'errors' => $errors,
            'title' => t('New Note'),
            'redirect' => $this->request->getStringParam('redirect'),
        )));
    }

    public function showNote()
    {
        $noteId = $this->request->getIntegerParam('noteId');
        $user = $this->getUser();
        $userId = $user['id'];

        $editingNote = $this->notesModel->getNoteByIdForUser($noteId, $userId);
        $tagsArr = $this->noteTagModel->getTagsForNote($noteId);

        $this->response->html($this->helper->layout->dashboard('Notebook:note_show/show', array(
            'title' => t('Note: %s', $editingNote['note_title']),
            'note' => $editingNote,
            'tags' => $tagsArr,
        )));
    }

    public function showEditModal(array $values = array(), array $errors = array())
    {
        $noteId = $this->request->getIntegerParam('noteId');
        $source = $this->request->getStringParam('call_source');
        $userId = $this->getUser()['id'];
        $editingNote = $this->notesModel->getNoteByIdForUser($noteId, $userId);
        $tagsArr = $this->noteTagModel->getTagsForNote($noteId);
        if (empty($values)) {
            $values = $editingNote;
            $values['source'] = $source;
        }
        $this->response->html($this->helper->layout->app('Notebook:note_edit/edit', array(
            'values' => $values,
            'errors' => $errors,
            'tags' => $tagsArr,
        )));
    }

    public function showDeleteModal(array $values = array(), array $errors = array())
    {
        $noteId = $this->request->getIntegerParam('noteId');
        $userId = $this->getUser()['id'];
        $deletingNote = $this->notesModel->getNoteByIdForUser($noteId, $userId);
        $this->response->html($this->template->render('Notebook:note_delete/delete', array(
            'deletingNote' => $deletingNote,
            'redirect' => $this->request->getStringParam('redirect'),
        )));
    }

    public function create()
    {
        $values = $this->request->getValues();
        $userId = $this->getUser()['id'];
        if ($this->notesModel->createNote($values, $userId)) {
            $this->flash->success(t('Note created successfully.'));
        } else {
            $this->flash->failure(t('Unable to create a new note.'));
        }

        $redirect = $this->request->getStringParam('redirect') === '';
        $this->response->redirect($this->helper->url->to('UserNotesAndTodosController', 'show', array('plugin' => 'Notebook'), $redirect));
    }

    public function save()
    {
        $values = $this->request->getValues();
        $userId = $this->getUser()['id'];
        if ($this->notesModel->saveNote($values, $userId)) {
            $this->flash->success(t('Note saved successfully.'));
        } else {
            $this->flash->failure(t('Unable to save a note.'));
        }

        $redirect = $this->request->getStringParam('redirect') === '';
        $source = $values['source'];
        if ($source == 'note')
        {
            $this->response->redirect($this->helper->url->to('UserNotesAndTodosController', 'showNote', array('plugin' => 'Notebook', 'noteId' => $values['noteId']), $redirect));
        }
        else
        {
            $this->response->redirect($this->helper->url->to('UserNotesAndTodosController', 'show', array('plugin' => 'Notebook'), $redirect));
        }
    }

    /**
     * Remove a note
     */
    public function delete()
    {
        $noteId = $this->request->getIntegerParam('noteId');
        $userId = $this->getUser()['id'];
        $this->checkCSRFParam();

        if ($this->notesModel->deleteNote($noteId, $userId)) {
            $this->flash->success(t('Note deleted successfully.'));
        } else {
            $this->flash->failure(t('Unable to delete this note.'));
        }

        $redirect = $this->request->getStringParam('redirect') === '';
        $this->response->redirect($this->helper->url->to('UserNotesAndTodosController', 'show', array('plugin' => 'Notebook'), $redirect));
    }

    public function filterNotes()
    {
        $search = urldecode($this->request->getStringParam('search'));
        $searchTagsStr = urldecode($this->request->getStringParam('searchTags'));
        $hasUntagged = strpos($searchTagsStr, 'untagged') !== false;
        $searchTags = $this->formatSearchTagsStr($searchTagsStr);

        $user = $this->getUser();
        $paginatorInstance = UserNotesPagination::getInstance($this->container);

        $paginator = $paginatorInstance->getUserNotesPaginator($user['id'], $search, $searchTags);
        $tags = array_map(function ($tag) use ($searchTags) {
            if (in_array($tag['id'], explode(',',$searchTags))) {
                $tag['isChecked'] = true;
            }
            return $tag;
        }, $this->noteTagModel->getUserTags($user['id']));

        $this->response->html($this->helper->layout->dashboard('Notebook:dashboard/show', array(
            'values' => array(
                'search' => $search,
                'searchTags' => $searchTags,
                'controller' => 'UserNotesAndTodosController',
                'action' => 'filterNotes',
                'pagination' => 'notes',
            ),
            'paginator' => $paginator,
            'user' => $user,
            'title' => t('Notes for %s', $this->helper->user->getFullname($user)),
            'tags' => $tags,
            'hasUntagged' => $hasUntagged
        )));
    }

    private function formatSearchTagsStr(string $searchTagsStr)
    {
        return implode(
            ',',
            array_unique(
                explode(',', $searchTagsStr)
            )
        );

    }

    public function download()
    {
        $noteId = $this->request->getIntegerParam('noteId');
        $userId = $this->getUser()['id'];
        $note = $this->notesModel->getNoteByIdForUser($noteId, $userId);

        if (empty($note)) {
            throw new \Kanboard\Core\Controller\PageNotFoundException();
        }

        $tags = $this->noteTagModel->getTagsForNote($noteId);
        $note['tags'] = $tags;

        $content = $this->documentService->getTxtNote($note);
        $filename = $this->documentService->getFileName($note);

        header('Content-Type: text/plain; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($content));

        echo $content;
        exit;
    }
}
