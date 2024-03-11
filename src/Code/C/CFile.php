<?php


namespace ItiCps\Code\C;


use ItiCps\Code\Core\CodeHeaderTrait;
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

    use CodeHeaderTrait;

    /**
     * CFile constructor.
     * @param string $name
     * @param string $extension
     * @param string $brief
     * @param bool $allowDate
     * @param bool $allowNote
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

    /**
     * @return string
     */
    private function getBrief(): string
    {
        return $this->brief;
    }

    /**
     * @return bool
     */
    private function isAllowedDate(): bool
    {
        return $this->allowDate;
    }

    /**
     * @return bool
     */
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

    protected function addFooter()
    {
        $this->getFooter()->addNewLine();
    }

}