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

    public function addString(string $str): Node
    {
        return $this->appendContents(new TextString($str));
    }

    /**
     * @param Node $node
     * @return Node
     * @throws \Exception
     */
    protected function appendContents(Node $node): Node
    {
        if (!($node instanceof Text or $node instanceof TextBlock)) {
            throw new \LogicException("You only can add Text or TextBlocks into a TextBlock node");
        }

        return parent::appendContents($node);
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