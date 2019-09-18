<?php

namespace ItiCps\Code\Contracts;

use ItiCps\Code\Node;

interface PlaceHolderInterface
{
    public function at(string $name);

    public function getPlace(string $name);

    public function setPlace(Node $node, string $name, bool $modifyPlaceName = true);
}