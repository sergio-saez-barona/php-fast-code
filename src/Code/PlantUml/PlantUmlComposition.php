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

namespace Ssaezba\PhpFastCode\PlantUml;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Core\Node;

class PlantUmlComposition extends PlantUmlSentence
{
    private $name = "";
    private $expression = "";

    /**
     * PlantUmlComposition constructor.
     * @param string $name
     * @param mixed $expression
     */
    public function __construct($name, $expression = "")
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
    public function setExpression($expression)
    {
        $this->expression = $expression;
        return $this;
    }

    public function dump(): void
    {
        $expression = ($this->expression instanceof Expression) ? $this->expression->toString() : $this->expression;
        
        $this->setSentence("{$this->name} *-- {$expression}");

        parent::dump();
    }
}