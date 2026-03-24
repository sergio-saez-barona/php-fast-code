<?php

namespace ItiCps\Code\Ada;

use ItiCps\Code\Core\CodeHeaderTrait;
use ItiCps\Code\Core\File;
use ItiCps\Code\Core\TextBlock;

abstract class AdaFile extends File
{
    public static array $sections = [];
    private string $brief;
    private bool $allowDate;
    private bool $allowNote;

    use CodeHeaderTrait;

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

    private function getBrief(): string
    {
        return $this->brief;
    }

    private function isAllowedDate(): bool
    {
        return $this->allowDate;
    }

    private function isAllowedNote(): bool
    {
        return $this->allowNote;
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
