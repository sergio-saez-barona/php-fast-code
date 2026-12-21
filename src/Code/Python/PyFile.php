<?php


namespace Ssaezba\PhpFastCode\Python;


use Ssaezba\PhpFastCode\Core\File;
use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\AppSupport\Support\Facades\Config;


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