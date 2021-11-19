<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:04
 */

namespace ItiCps\Code\Typescript;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\Node;

class TSLValue extends TSSentence
{
    private $varname = "";
    private $expression = "";

    /**
     * TSLValue constructor.
     * @param string $name
     * @param mixed $expression
     */
    public function __construct(string $name, $expression = "")
    {
        parent::__construct("");

        $this->varname = $name;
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

    public function dump()
    {
        $expression = ($this->expression instanceof Expression) ? $this->expression->toString() : $this->expression;
        
        $this->setSentence("{$this->varname} = {$expression}");
    
        parent::dump();
    }
}