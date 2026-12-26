<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\C;


use Ssaezba\PhpFastCode\Core\CodeHeaderTrait;
use Ssaezba\PhpFastCode\Core\File;
use Ssaezba\PhpFastCode\Core\TextBlock;


abstract class CFile extends File
{
    public static array $sections = [];
    private string $brief;
    private bool $allowDate;
    private bool $allowNote;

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

            if (!empty($label)) {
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