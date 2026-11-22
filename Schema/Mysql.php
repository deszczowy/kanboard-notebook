<?php

namespace Kanboard\Plugin\Notebook\Schema;

use PDO;

const VERSION = 2;

function version_1(PDO $pdo)
{
    $pdo->exec('
        CREATE TABLE IF NOT EXISTS notebook (
            id INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY,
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
            id INTEGER NOT NULL AUTO_INCREMENT PRIMARY KEY,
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
        ALTER TABLE notebook
        MODIFY modified_on TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
            ON UPDATE CURRENT_TIMESTAMP;
    ');
}
