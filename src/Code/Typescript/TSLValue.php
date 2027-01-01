<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:04
 */

namespace Ssaezba\PhpFastCode\Typescript;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Core\Node;

class TSLValue extends TSSentence
{
    private string $name;
    private mixed $expression;

    /**
     * TSLValue constructor.
     * @param string $name
     * @param mixed $expression
     */
    public function __construct(string $name, $expression = "")
    {
        parent::__construct("");

        $this->name = $name;
        $this->expression = $expression;
    }

    /**
     * @param mixed $expression
     *
     * @return $this
     */
    public function setExpression($expression): static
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