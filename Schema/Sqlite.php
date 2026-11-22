<?php

namespace Kanboard\Plugin\Notebook\Schema;

use PDO;

const VERSION = 2;

function version_1(PDO $pdo)
{
    $pdo->exec('
        CREATE TABLE IF NOT EXISTS notebook (
            id INTEGER PRIMARY KEY NOT NULL,
            note_owner_id INTEGER NOT NULL,
            note_owner_type TEXT NOT NULL,
            note_title TEXT NOT NULL,
            note_content TEXT NOT NULL,
            created_on TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            created_by INTEGER NOT NULL,
            modified_on TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            modified_by INTEGER NOT NULL
        );'
    );

    $pdo->exec('
        CREATE TABLE IF NOT EXISTS notebook_tag (
            id INTEGER PRIMARY KEY,
            name TEXT NOT NULL,
            user_id INTEGER NOT NULL,
            color_id TEXT DEFAULT NULL,
            UNIQUE (user_id, name)
        );'
    );

    $pdo->exec('
        CREATE TABLE IF NOT EXISTS notebook_note_has_tag (
            note_id INTEGER NOT NULL,
            tag_id INTEGER NOT NULL,
            FOREIGN KEY (note_id) REFERENCES notebook(id) ON DELETE CASCADE,
            FOREIGN KEY (tag_id) REFERENCES notebook_tag(id) ON DELETE CASCADE,
            UNIQUE (tag_id, note_id)
        );'
    );
}

function version_2(PDO $pdo)
{
    $pdo->exec('
    CREATE TRIGGER IF NOT EXISTS update_notebook_modified_on
    AFTER UPDATE ON notebook
    FOR EACH ROW
    WHEN OLD.modified_on <> CURRENT_TIMESTAMP
    BEGIN
        UPDATE notebook
        SET modified_on = CURRENT_TIMESTAMP
        WHERE id = OLD.id;
    END;');
}
