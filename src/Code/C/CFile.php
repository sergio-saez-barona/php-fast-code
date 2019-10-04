<?php


namespace ItiCps\Code\C;


use ItiCps\Code\Core\File;
use ItiCps\Code\Core\Node;
use ItiCps\Code\Core\TextBlock;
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

        $this->addSections();
    }

    protected function dumpPrefix()
    {
        parent::dumpPrefix();

        $header = $this->getHeaderNode();

        $header->dump();
    }

    protected function getHeaderNode(): TextBlock
    {
        /** @var TextBlock $header */
        $header = Factory::createTextBlock();
        /** @var CCommentBlock $comment */
        $comment = $header->addCommentBlock(null, true);

        $comment->addLine("@file {$this->getFilename()}");
        $comment->addLine("");
        foreach (Config::get("code.authors", []) as $author) {
            $comment->addLine("@author {$author}");
        }

        $license = Config::get("code.license", "");
        if ($license) {
            $comment->addLine("@license {$license}");
        }

        $header->addNewLine();

        return $header;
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

    protected function dumpSuffix()
    {
        Buffer::emptyline();

        parent::dumpSuffix();
    }

}