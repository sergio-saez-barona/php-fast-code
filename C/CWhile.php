<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 19/10/17
 * Time: 10:52
 */

namespace ItiCps\Support\Code\C;


class CWhile extends CBlock
{
    private $condition;

    /**
     * CWhile constructor.
     * @param $condition
     */
    public function __construct($condition)
    {
        parent::__construct();

        $this->condition = $condition;
    }

    public function dump()
    {
        $this->put("while ({$this->condition}) {");
        $this->tab();
        parent::dump();
        $this->untab();
        $this->put("}");
    }
    
}