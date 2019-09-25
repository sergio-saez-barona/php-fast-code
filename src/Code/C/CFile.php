<?php


namespace ItiCps\Code\C;


use ItiCps\Code\Core\File;
use ItiCps\Code\Core\Node;
use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\Facades\Factory;
use ItiCps\Support\Facades\Config;


abstract class CFile extends File
{
    protected $sections = [];

    /**
     * CFile constructor.
     * @param string $name
     * @param string $extension
     */
    public function __construct(string $name, string $extension)
    {
        parent::__construct($name, $extension);

        $this->addHeader();
        $this->addSections();
        $this->addFooter();
    }

    protected function addHeader()
    {
        /** @var CCommentBlock $header */
        $header = $this->addCommentBlock(null, true);

        $header->addLine("@file {$this->getFilename()}");
        $header->addLine("");
        foreach (Config::get("code.authors", []) as $author) {
            $header->addLine("@author {$author}");
        }

        $license = Config::get("code.license", "");
        if ($license) {
            $header->addLine("@license {$license}");
        }

        $this->addNewLine();
    }

    protected function addSections()
    {

        foreach ($this->sections as $id => $label) {
            /** @var Node $section */
            $section = $this->addTextBlock()->as($id);

            if ($label != "") {
                /** @var Node $header */
                $header = Factory::create("comment-line-sep", $label, 80);

                $section->setHeader($header, true);
            }
        }
    }

    protected function addFooter()
    {
        $this->addNewLine();
    }

}