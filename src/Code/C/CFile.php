<?php


namespace ItiCps\Code\C;


use ItiCps\Code\Core\File;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Support\Facades\Config;


abstract class CFile extends File
{
    public static $sections = [];
    public $note;
    public $brief;

    /**
     * CFile constructor.
     * @param string $name
     * @param string $extension
     */
    public function __construct(string $name, string $extension)
    {
        parent::__construct($name, $extension);

        $this->addHeader();
        $this->addSections();
        $this->addFooter();
    }

    /**
     * @param string $note
     * @return CFile
     */
    public function setNote(string $note): CFile
    {
        $this->note = $note;

        return $this;
    }

    /**
     * @param string $brief
     * @return CFile
     */
    public function setBrief(string $brief): CFile
    {
        $this->brief = $brief;

        return $this;
    }

    protected function addHeader()
    {
        $header = $this->getHeader();

        /** @var CCommentBlock $comment */
        $comment = $header->addCommentBlock("", true);

        $comment->addLine("@file {$this->getFilename()}");
        $comment->addNewLine();
        foreach (Config::get("code.authors", []) as $author) {
            $comment->addLine("@author {$author}");
        }

        $license = Config::get("code.license", "");
        if ($license) {
            $comment->addLine("@license {$license}");
        }

        if ($note) {
            $comment->addNewLine();
            $comment->addLine("@note {$note}");
        }

        if ($brief) {
            $comment->addNewLine();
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