<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Idml;

use Ssaezba\PhpFastCode\Core\CodeHeaderTrait;
use Ssaezba\PhpFastCode\Core\File;
use Ssaezba\PhpFastCode\Core\NewLine;
use Ssaezba\PhpFastCode\Core\TextBlock;

class IdmlFile extends File
{
    use CodeHeaderTrait;

    private string $brief;

    public static array $sections = [
        "imports" => [IdmlImport::class, NewLine::class],
        "extensions" => [IdmlExtension::class],
        "module" => [IdmlModule::class]
    ];

    /**
     * IdmlFile constructor.
     * @param string $name
     * @param string $extension
     * @param string $brief
     */
    public function __construct(string $name, string $extension = "idml", string $brief = "")
    {
        parent::__construct($name, $extension);

        $this->brief = $brief;

        $this->addHeader();
        $this->addSections();
        $this->addFooter();
    }

    protected function addSections(): void
    {
        foreach (static::$sections as $id => $allowedClasses) {
            /** @var TextBlock $section */
            $section = $this->addTextBlock()->as($id);

            $section->allow(...$allowedClasses);

            $section->setConditionalFooter(true);
        }
    }

    protected function addFooter(): void
    {
        // $this->getFooter()->addNewLine();
    }

    private function getBrief(): string
    {
        return $this->brief;
    }

}