<?php


namespace ItiCps\Code\C;


use ItiCps\Code\Core\File;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Support\Facades\Config;


abstract class CFile extends File
{
    public static $sections = [];

    /**
     * CFile constructor.
     * @param string $name
     * @param string $extension
     */
    public function __construct(string $name, string $extension, string $brief = "")
    {
        parent::__construct($name, $extension);

        $this->addHeader($brief);
        $this->addSections();
        $this->addFooter();
    }

    protected function addHeader(string $brief)
    {
        $header = $this->getHeader();

        /** @var CCommentBlock $comment */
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

        $note = Config::get("code.note", "");
        if ($note) {
            $comment->addLine("");
            $comment->addLine("@note {$note}");
        }

        if ($brief) {
            $comment->addLine("");
            $comment->addLine("@brief");
            $comment->addLine(Buffer::getTab() . $brief);
        }

        $header->addNewLine();
    }

    protected function addSections()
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

    protected function addFooter()
    {
        $this->getFooter()->addNewLine();
    }

}