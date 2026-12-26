<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Contracts;

use Ssaezba\PhpFastCode\Core\Node;

interface PlaceHolderInterface
{
    public function at(string $name): Node;

    public function getPlace(string $name, bool $ignoreError = false): ?Node;

    public function setPlace(Node $node, string $name, bool $modifyPlaceName = true): void;
}