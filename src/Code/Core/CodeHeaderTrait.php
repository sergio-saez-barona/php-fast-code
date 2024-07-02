<?php

namespace ItiCps\Code\Core;

use ItiCps\Code\Facades\Buffer;
use ItiCps\Support\Facades\Config;

trait CodeHeaderTrait
{
    protected function addHeader(): void
    {
        $header = $this->getHeader();

        $comment = $header->addCommentBlock("", true);

        $comment->addLine("@file {$this->getFilename()}");
        $comment->addLine("");
        foreach (Config::get("code.authors", []) as $author) {
            $comment->addLine("@author {$author}");
        }

        $license = Config::get("code.license", "");
        if ($license) {
            $comment->addLine("@license {$license}");
        }

        $timeZone = Config::get("code.time_zone", "");
        if ($this->isAllowedDate() && $timeZone) {
            $comment->addLine("");
            $dateTime = new \DateTime("now", new \DateTimeZone($timeZone));
            $date = $dateTime->format("Y-m-d H:i");
            $comment->addLine("@date {$date}");
        }

        $note = Config::get("code.note", "");
        if ($this->isAllowedNote() && $note) {
            $comment->addLine("");
            $comment->addLine("@note {$note}");
        }

        if ($this->brief) {
            $comment->addLine("");
            $comment->addLine("@brief");
            $comment->addLine(Buffer::getTab() . $this->brief);
        }

        $header->addNewLine();
    }

    abstract private function getBrief(): string;

    private function isAllowedDate(): bool { return true;}

    private function isAllowedNote(): bool { return true;}

}