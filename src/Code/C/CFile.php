<?php


namespace ItiCps\Code\C;


use ItiCps\Code\Facades\Factory;
use ItiCps\Code\Core\Node;
use ItiCps\Code\Core\File;
use ItiCps\Support\Facades\Config;

class CFile extends File
{

    /**
     * CFile constructor.
     */
    public function __construct(string $name)
    {
        parent::__construct($name, "c");

        $this->addHeader();
        Buffer::emptyline();
        $this->addSections();
    }


    private function addHeader()
    {
        /** @var CCommentBlock $header */
        $header = $this->addCommentBlock(null, true);

        $header->addLine("@file {$this->getFilename()}");
        $header->addLine("");
        foreach (Config::get("code.authors", []) as $author) {
            $header->addLine("@author {$author}");
        }

        $str = strtoupper(str_replace(["-", "."], "_", $this->getFilename()));
        $this->addString("#define {$str}");
    }

    private function addSections()
    {
        $sections = [
            "includes" => "Includes",
            "global-vars" => "Global Variables",
            "local-vars" => "Local Variables",
            "defs" => "", // Without header
            "local-code" => "Local Functions",
            "global-code" => "Exported Functions",
        ];

        foreach ($sections as $id => $label) {
            /** @var Node $section */
            $section = $this->addBlock()->as($id);

            if ($label != "") {
                /** @var Node $header */
                $header = Factory::create("comment-line-sep", $label, 80);

                $section->setHeader($header, true);
            }
        }
    }

}