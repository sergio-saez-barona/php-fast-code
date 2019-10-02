<?php
/*
 * php-fast-code
 * @file: TextBlock.php
 * @author: ssaez
 */

namespace ItiCps\Code\Core;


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
        $this->allow += [TextBlock::class, Text::class];
    }

    /**
     * @param mixed $header
     * @param bool $conditional
     * @return Node
     */
    public function setHeader($header, $conditional = false): TextBlock
    {
        $this->header = $header;
        if ($header instanceof Node) {
            $header->setParent($this);
        }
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
        $this->footer = $footer;
        if ($footer instanceof Node) {
            $footer->setParent($this);
        }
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