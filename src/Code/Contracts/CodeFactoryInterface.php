<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Contracts;

use Ssaezba\PhpFastCode\Core\Node;

interface CodeFactoryInterface
{
    public function getLang(): string;

    public function create(string $nodeName, ...$arguments): Node;
}