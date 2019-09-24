<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 19/10/17
 * Time: 10:52
 */

namespace ItiCps\Code\C;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

class CDo extends TextBlock
{
    private $condition;

    /**
     * CDo constructor.
     * @param $condition
     */
    public function __construct($condition)
    {
        $this->condition = $condition;
    }

    /**
     * @param mixed $condition
     * @return CDo
     */
    public function setCondition($condition): CDo
    {
        $this->condition = $condition;

        return $this;
    }

    public function dump()
    {
        $condition = Expression::string($this->condition);

        Buffer::put("do {");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("} while ({$condition});");
    }

}