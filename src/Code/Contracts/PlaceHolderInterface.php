<?php

namespace Ssaezba\PhpFastCode\Contracts;

use Ssaezba\PhpFastCode\Core\Node;

interface PlaceHolderInterface
{
    public function at(string $name): Node;

    public function getPlace(string $name, bool $ignoreError = false): ?Node;

    public function setPlace(Node $node, string $name, bool $modifyPlaceName = true): void;
}