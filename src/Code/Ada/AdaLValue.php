<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Ada;

use Ssaezba\PhpFastCode\Core\Expression;

class AdaLValue extends AdaSentence
{
    private string $varname;
    private Expression|string $expression;

    public function __construct(string $name, Expression|string $expression = "")
    {
        parent::__construct("");

        $this->varname = $name;
        $this->expression = $expression;
    }

    public function setExpression(Expression|string $expression): self
    {
        $this->expression = $expression;
        return $this;
    }

    public function dump(): void
    {
        $expression = Expression::string($this->expression);
        $this->setSentence("{$this->varname} := {$expression}");

        parent::dump();
    }
}
