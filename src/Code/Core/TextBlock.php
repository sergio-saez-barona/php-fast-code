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
    private $header = null;
    private $conditionalHeader = false;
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

    public function dump()
    {
        if (!$this->conditionalHeader || $this->hasContents()) {
            $this->dumpNode($this->header);
        }

        parent::dump();

        if (!$this->conditionalFooter || $this->hasContents()) {
            $this->dumpNode($this->footer);
        }
    }

}