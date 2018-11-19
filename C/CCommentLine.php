<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 20/10/17
 * Time: 19:37
 */

namespace ItiCps\Support\Code\C;

use ItiCps\Support\Code\FinalNode;

class CCommentLine extends FinalNode
{
    private $line;

    /**
     * CCommentLine constructor.
     * @param $line
     */
    public function __construct($line)
    {
        parent::__construct();

        $this->line = trim($line);
    }

    public function dump()
    {
        $this->put("// {$this->line}");
    }

}