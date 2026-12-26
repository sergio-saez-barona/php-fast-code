<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:04
 */

namespace Ssaezba\PhpFastCode\C;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Core\Node;

class CLValue extends CSentence
{
    private $name;
    private Expression|string $expression;

    /**
     * CLValue constructor.
     * @param string $name
     * @param Expression|string $expression
     */
    public function __construct(string $name, Expression|string $expression = "")
    {
        parent::__construct("");

        $this->name = $name;
        $this->expression = $expression;
    }

    /**
     * @param Expression|string $expression
     * @return CLValue
     */
    public function setExpression(Expression|string $expression): static
    {
        $this->expression = $expression;
        return $this;
    }

    public function dump(): void
    {
        $expression = Expression::string($this->expression);
        
        $this->setSentence("{$this->name} = {$expression}");

        parent::dump();
    }


}