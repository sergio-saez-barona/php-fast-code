<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Ada;

use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

/**
 * Subtype declaration: subtype Name is Base_Type [constraint];
 */
class AdaSubtypeDecl extends Text
{
    private string $name;
    private string $definition;

    /**
     * @param string $name Subtype name
     * @param string $definition e.g. "Integer range 1 .. 100"
     */
    public function __construct(string $name, string $definition)
    {
        $this->name = $name;
        $this->definition = $definition;
    }

    public function dump(): void
    {
        Buffer::put("subtype {$this->name} is {$this->definition};");
    }
}
