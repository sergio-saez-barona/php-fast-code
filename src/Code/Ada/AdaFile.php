<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Ada;

use Ssaezba\PhpFastCode\Core\CodeHeaderTrait;
use Ssaezba\PhpFastCode\Core\File;
use Ssaezba\PhpFastCode\Core\TextBlock;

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

    public function unsetHeader(): void
    {
        $this->getHeader()->setContents([]);
    }

    protected function addSections(): void
    {
        foreach (static::$sections as $id => $label) {
            /** @var TextBlock $section */
            $section = $this->addTextBlock()->as($id, $label);

            if ($label != "") {
                $section->getHeader()->addNewLine();
                $section->getHeader()->addCommentLineSep($label, 80);
                $section->setConditionalHeader(true);
            }
        }
    }
}
