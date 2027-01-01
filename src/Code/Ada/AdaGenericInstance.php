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
 * Generic package/procedure/function instantiation:
 *
 *   package Name is new Generic_Pkg (Param1, Param2);
 *   package Name is new Generic_Pkg (Formal1 => Actual1, Formal2 => Actual2);
 *   procedure Name is new Generic_Proc (Formal => Actual);
 *   function Name is new Generic_Func (Formal => Actual);
 */
class AdaGenericInstance extends Text
{
    private string $kind; // "package", "procedure", "function"
    private string $name;
    private string $genericName;
    private AdaTuple $actuals;

    /**
     * @param string $kind "package", "procedure" or "function"
     * @param string $name Instance name
     * @param string $genericName Generic unit to instantiate
     * @param array $actuals Numeric-indexed for positional, string-indexed for named
     */
    public function __construct(string $kind, string $name, string $genericName, array $actuals = [])
    {
        $this->kind = $kind;
        $this->name = $name;
        $this->genericName = $genericName;
        $this->actuals = new AdaTuple($actuals);
    }

    /**
     * Adds a positional actual parameter.
     */
    public function addActual($value): self
    {
        $this->actuals->addValue($value);
        return $this;
    }

    /**
     * Adds a named actual parameter (formal => actual).
     */
    public function addNamedActual(string $formal, $actual): self
    {
        $this->actuals->addNamed($formal, $actual);
        return $this;
    }

    /**
     * Returns the underlying AdaTuple for direct manipulation.
     */
    public function getActuals(): AdaTuple
    {
        return $this->actuals;
    }

    public function dump(): void
    {
        $paramsStr = !$this->actuals->isEmpty() ? " {$this->actuals->toString()}" : "";

        Buffer::put("{$this->kind} {$this->name} is new {$this->genericName}");
        Buffer::put("  {$paramsStr};");
    }
}
