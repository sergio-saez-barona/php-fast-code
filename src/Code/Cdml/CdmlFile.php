<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Cdml;
use Ssaezba\PhpFastCode\Core\CodeHeaderTrait;
use Ssaezba\PhpFastCode\Core\File;
use Ssaezba\PhpFastCode\Core\NewLine;
use Ssaezba\PhpFastCode\Core\TextBlock;

/**
 * A CDML file, with the places `imports`, `extensions` and `package`
 */
class CdmlFile extends File
{
    use CodeHeaderTrait;

    private string $brief;

    public static array $sections = [
        "imports" => [CdmlImport::class, CdmlCommentLine::class, CdmlCommentBlock::class, NewLine::class],
        "extensions" => [CdmlExtension::class, CdmlCommentLine::class, CdmlCommentBlock::class, NewLine::class],
        "package" => [CdmlPackage::class, CdmlCommentLine::class, CdmlCommentBlock::class, NewLine::class],
    ];

    public function __construct(string $name, string $extension = "cdml", string $brief = "")
    {
        parent::__construct($name, $extension);
        $this->brief = $brief;
        $this->addHeader();
        $this->addSections();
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

    private function getBrief(): string
    {
        return $this->brief;
    }
}
