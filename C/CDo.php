<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 19/10/17
 * Time: 10:52
 */

namespace ItiCps\Support\Code\C;

use ItiCps\Support\Code\Expression;
use ItiCps\Support\Code\Node;

class CDo extends Node
{
    private $condition;

    /**
     * CDo constructor.
     * @param $condition
     */
    public function __construct($condition)
    {
        parent::__construct();

        $this->condition = $condition;
    }

    public function dump()
    {
        $condition = ($this->condition instanceof Expression) ? $this->condition->toString() : $this->condition;

        $this->put("do {");
        $this->tab();
        parent::dump();
        $this->untab();
        $this->put("} while ({$condition});");
    }

}