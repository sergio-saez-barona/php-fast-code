<?php

namespace ItiCps\Code\Contracts;

use ItiCps\Code\Core\Block;
use ItiCps\Code\Core\Node;

interface PlaceHolderInterface
{
    public function at(string $name): Block;

    public function getPlace(string $name);

    public function setPlace(Node $node, string $name, bool $modifyPlaceName = true);
}