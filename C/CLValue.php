<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:04
 */

namespace ItiCps\Support\Code\C;

use ItiCps\Support\Code\Expression;
use ItiCps\Support\Code\Node;

class CLValue extends CSentence
{
    private $varname = "";
    private $expression = "";

    /**
     * CLValue constructor.
     * @param string $name
     * @param string $expression
     */
    public function __construct($name, $expression= "")
    {
        parent::__construct("");

        $this->varname = $name;
        $this->expression = $expression;
    }

    /**
     * @param string $expression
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