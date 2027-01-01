<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Python;


use Ssaezba\PhpFastCode\Core\File;
use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Core\CodeHeader;


class PyFile extends File
{
    public static array $sections = [];
    private string $brief;
    private bool $allowDate;
    private bool $allowNote;

    /**
     * PyFile constructor.
     * @param string $name
     * @param string $brief
     * @param bool $allowDate
     * @param bool $allowNote
     */
    public function __construct(string $name, string $brief = "", bool $allowDate = true, bool $allowNote = true)
    {
        parent::__construct($name, "py");
        $this->brief = $brief;
        $this->allowDate = $allowDate;
        $this->allowNote = $allowNote;

        $this->addHeader();
        $this->addSections();
        $this->addFooter();
    }

    protected function addHeader(): void
    {
        $header = $this->getHeader();

        /** @var CCommentBlock $comment */
        $comment = $header->addCommentBlock("", true);

        foreach (CodeHeader::lines($this->allowNote) as $line) {
            $comment->addLine($line);
        }
        if ($this->brief) {
            $comment->addLine("");
            $comment->addLine("@brief");
            $comment->addLine(Buffer::getTab() . $this->brief);
        }

        $header->addNewLine();
    }

    protected function addSections(): void
    {
        foreach (static::$sections as $id => $label) {
            /** @var TextBlock $section */
            $section = $this->addTextBlock()->as($id, $label);

            if ($label != "") {
                $section->getHeader()->addCommentLineSep($label, 80);
                $section->setConditionalHeader(true);
            }

            $section->getFooter()->addNewLine();
            $section->setConditionalFooter(true);
        }
    }

    protected function addFooter(): void
    {
        $this->getFooter()->addNewLine();
    }
}