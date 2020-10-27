<?php

namespace ItiCps\Code\Contracts;

use ItiCps\Code\Core\Node;

interface CodeFactoryInterface
{
    public function getLang(): string;

    public function create(string $nodeName, ...$arguments): Node;
}