<?php

namespace ItiCps\Code\Contracts;

use ItiCps\Code\Core\Node;

interface PlaceHolderInterface
{
    public function at(string $name): Node;

    public function getPlace(string $name, bool $ignoreError = false): ?Node;

    public function setPlace(Node $node, string $name, bool $modifyPlaceName = true): void;
}