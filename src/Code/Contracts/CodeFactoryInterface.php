<?php

namespace Ssaezba\PhpFastCode\Contracts;

use Ssaezba\PhpFastCode\Core\Node;

interface CodeFactoryInterface
{
    public function getLang(): string;

    public function create(string $nodeName, ...$arguments): Node;
}