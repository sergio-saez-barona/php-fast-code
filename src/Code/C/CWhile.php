<?php

namespace ItiCps\Code\C;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

class CWhile extends TextBlock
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

    /**
     * @param mixed $condition
     * @return CWhile
     */
    public function setCondition($condition): CWhile
    {
        $this->condition = $condition;

        return $this;
    }

    public function dump()
    {
        $condition = Expression::string($this->condition);

        Buffer::put("while ({$condition}) {");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }

}