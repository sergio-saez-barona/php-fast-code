<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 19/10/17
 * Time: 10:52
 */

namespace ItiCps\Support\Code\C;


class CDo extends CBlock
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
        $this->put("do {");
        $this->tab();
        parent::dump();
        $this->untab();
        $this->put("} while ({$this->condition});");
    }

}