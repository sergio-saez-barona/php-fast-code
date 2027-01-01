<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Ada;

use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

/**
 * Simple type derivation (non-tagged):
 *   type Name is new Parent;
 *   type Name is new Parent range 0 .. 100;
 */
class AdaTypeDerived extends Text
{
    private string $name;
    private string $parent;
    private string $constraint;

    /**
     * @param string $name New type name
     * @param string $parent Parent type
     * @param string $constraint Optional constraint (e.g. "range 0 .. 100")
     */
    public function __construct(string $name, string $parent, string $constraint = "")
    {
        $this->name = $name;
        $this->parent = $parent;
        $this->constraint = $constraint;
    }

    public function setConstraint(string $constraint): self
    {
        $this->constraint = $constraint;
        return $this;
    }

    public function dump(): void
    {
        $constraintStr = ($this->constraint != "") ? " {$this->constraint}" : "";
        Buffer::put("type {$this->name} is new {$this->parent}{$constraintStr};");
    }
}
