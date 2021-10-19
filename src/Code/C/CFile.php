<?php


namespace ItiCps\Code\C;


use ItiCps\Code\Core\File;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;
use ItiCps\Support\Facades\Config;


abstract class CFile extends File
{
    public static $sections = [];
    private $brief;
    private $allowDate;
    private $allowNote;

    /**
     * CFile constructor.
     * @param string $name
     * @param string $extension
     * * @param string $brief
     */
    public function __construct(string $name, string $extension, string $brief = "", bool $allowDate = true, bool $allowNote = true)
    {
        parent::__construct($name, $extension);
        $this->brief = $brief;
        $this->allowDate = $allowDate;
        $this->allowNote = $allowNote;

        $this->addHeader();
        $this->addSections();
        $this->addFooter();
    }

    protected function addHeader()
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

        $timeZone = Config::get("code.time_zone", "");
        if ($this->allowDate && $timeZone) {
            $comment->addLine("");
            $dateTime = new \DateTime("now", new \DateTimeZone($timeZone));
            $date = $dateTime->format("Y-m-d H:i");
            $comment->addLine("@date {$date}");
        }

        $note = Config::get("code.note", "");
        if ($this->allowNote && $note) {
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