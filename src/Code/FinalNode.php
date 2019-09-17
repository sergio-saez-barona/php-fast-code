<?php

namespace ItiCps\Support\Code;


use ItiCps\Support\Str;

class FinalNode extends Node
{
    public function add($node, ...$arguments): Node
    {
        throw \Exception("{$this->nodeName} nodes cannot have any nested content");
    }

    public function addString(string $str): Node
    {
        throw \Exception("{$this->nodeName} nodes cannot have any nested content");
    }

}