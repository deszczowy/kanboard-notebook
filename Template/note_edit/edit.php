<div class="page-header">
    <h2><?= $values['note_title']?></h2>
</div>
<form method="post" action="<?= $this->url->href('UserNotesAndTodosController', 'save', array('plugin' => 'Notebook')) ?>" autocomplete="off">
    <?= $this->form->csrf() ?>

    <div class="note-form-container">
        <div class="note-form-main-column">
            <?= $this->note->renderTitleField($values, $errors) ?>
            <?= $this->note->renderDescriptionField($values, $errors) ?>
            <?= $this->note->renderTagField($this->user->getId(), $tags) ?>
            <?= $this->note->renderHiddenIdField('noteId', $values['id']) ?>
            <?= $this->note->renderHiddenIdField('source', $values['source']) ?>
        </div>

        <div class="note-form-bottom">

            <?= $this->modal->submitButtons() ?>
        </div>
    </div>
</form>
