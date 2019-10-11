<?php
/*
 * php-fast-code
 * @file: TextBlock.php
 * @author: ssaez
 */

namespace ItiCps\Code\Core;

use ItiCps\Code\Facades\Factory;

class TextBlock extends Block
{
    /** @var TextBlock $header */
    private $header = null;
    private $conditionalHeader = false;
    /** @var TextBlock $footer */
    private $footer = null;
    private $conditionalFooter = false;

    /**
     * TextBlock constructor.
     */
    public function __construct()
    {
        $this->allow(TextBlock::class, Text::class);
    }

    /**
     * @param mixed $header
     * @param bool $conditional
     * @return Node
     */
    public function setHeader($header, $conditional = false): TextBlock
    {
        $this->header = (is_string($header)) ? Factory::createText($header) : $header;

        $this->header->setParent($this);
        $this->conditionalHeader = $conditional;

        return $this;
    }

    /**
     * @return TextBlock
     */
    public function getHeader(): TextBlock
    {
        return $this->header;
    }

    /**
     * @param mixed $footer
     * @param bool $conditional
     * @return Node
     */
    public function setFooter($footer, $conditional = false): TextBlock
    {
        $this->footer = (is_string($footer)) ? Factory::createText($footer) : $footer;

        $footer->setParent($this);
        $this->conditionalFooter = $conditional;

        return $this;
    }

    /**
     * @return TextBlock
     */
    public function getFooter(): TextBlock
    {
        return $this->footer;
    }

    /**
     * @param bool $conditionalHeader
     */
    public function setConditionalHeader(bool $conditionalHeader): void
    {
        $this->conditionalHeader = $conditionalHeader;
    }

    /**
     * @param bool $conditionalFooter
     */
    public function setConditionalFooter(bool $conditionalFooter): void
    {
        $this->conditionalFooter = $conditionalFooter;
    }


    protected function preDump()
    {
        if (!$this->conditionalHeader || $this->hasContents()) {
            $this->dumpNode($this->header);
        }
    }

    protected function postDump()
    {
        if (!$this->conditionalFooter || $this->hasContents()) {
            $this->dumpNode($this->footer);
        }
    }

}