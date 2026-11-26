<div class="note-form-container note-content">
    <?= $this->modal->large('edit', '', 'UserNotesAndTodosController', 'showEditModal', array('plugin' => 'Notebook', 'noteId' => $note['id'], 'call_source' => 'note')) ?>
    <?= $this->modal->large('trash', '', 'UserNotesAndTodosController', 'showDeleteModal', array('plugin' => 'Notebook', 'noteId' => $note['id'])) ?>
    <article class="markdown">
        <?= $this->text->markdown($note['note_content']); ?>
    </article>
    <?php foreach ($tags as $tag): ?>
        <span class="table-list-category task-list-tag <?= $tag['color_id'] ? "color-{$tag['color_id']}" : '' ?>">
            <?= $this->text->e($tag['name']) ?>
        </span>
    <?php endforeach ?>
</div>
