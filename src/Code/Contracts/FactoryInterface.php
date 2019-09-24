<?php

namespace ItiCps\Code\Contracts;

use ItiCps\Code\Core\Node;

interface FactoryInterface
{
    public function getLang(): string;

    public function create(string $nodeName, ...$arguments): Node;
}