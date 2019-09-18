<?php

namespace ItiCps\Code;

use ItiCps\Utilities\Str;

class FinalNode extends Node
{
    public function add($node, ...$arguments): Node
    {
        throw new \LogicException("{$this->nodeName} nodes cannot have any nested content");
    }

    public function addString(string $str): Node
    {
        throw new \LogicException("{$this->nodeName} nodes cannot have any nested content");
    }

}