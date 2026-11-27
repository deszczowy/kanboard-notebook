<?php

namespace Kanboard\Plugin\Notebook\Service;

use Kanboard\Core\Base;

class DocumentService extends Base
{
    function sanitize(string $text)
    {
        $text = trim($text);
        $text = mb_strtolower($text, 'UTF-8');
        $text = preg_replace('/\s+/u', '_', $text);
        $text = preg_replace('/[^\p{L}\p{N}_-]/u', '', $text);
        $text = preg_replace('/_+/', '_', $text);

        return trim($text, '_');
    }

    public function getTxtNote(array $note)
    {
        $content = (string) $note['note_content'];

        if (!empty($note['tags']))
        {
            $content .= "\n\n";
        }

        foreach ($note['tags'] as $tag)
        {
            $content .= "\n#" . $tag['name'];
        }

        return $content;
    }

    public function getFileName(array $note)
    {
        $title = (string) $note['note_title'];
        $title = $this->sanitize($title);
        $title = $title . '.txt';
        return $title;
    }
}
