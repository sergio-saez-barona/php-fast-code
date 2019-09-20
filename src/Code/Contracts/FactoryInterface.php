<?php

namespace ItiCps\Code\Contracts;

use ItiCps\Code\Node;

interface FactoryInterface
{
    public function getLang(): string;

    public function create(string $nodeName, ...$arguments): Node;
}