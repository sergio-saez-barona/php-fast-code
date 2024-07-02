<?php

namespace ItiCps\Code\Typescript;

use ItiCps\Code\Core\File;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

class TSFile extends File
{
    public static array $sections = [
        "imports" => "Imports",
        "types" => "Types",
        "code" => "", // Without header
    ];

    /**
     * TSFile constructor.
     */
    public function __construct(string $name)
    {
        parent::__construct($name, "ts");

        $this->addSections();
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
}