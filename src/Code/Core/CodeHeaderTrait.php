<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Core;

use Ssaezba\PhpFastCode\Facades\Buffer;

trait CodeHeaderTrait
{
    /**
     * The header comment: the lines of CodeHeader (the generated ones, or the user ones if the note is not
     * allowed, for templates of hand-written code) and the brief description of the file, if any
     */
    protected function addHeader(): void
    {
        $lines = CodeHeader::lines($this->isAllowedNote());
        if (empty($lines) && !$this->brief) {
            return;
        }
        $header = $this->getHeader();
        $comment = $header->addCommentBlock("", true);
        foreach ($lines as $line) {
            $comment->addLine($line);
        }
        if ($this->brief) {
            if (!empty($lines)) {
                $comment->addLine("");
            }
            $comment->addLine("@brief");
            $comment->addLine(Buffer::getTab() . $this->brief);
        }
    }

    abstract private function getBrief(): string;

    private function isAllowedDate(): bool { return true;}

    private function isAllowedNote(): bool { return true;}

}