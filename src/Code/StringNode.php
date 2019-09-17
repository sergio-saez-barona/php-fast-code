<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 8/01/19
 * Time: 11:58
 */

namespace ItiCps\Support\Code;


class StringNode extends FinalNode
{
    private $text;

    public function __construct($text)
    {
        parent::__construct();

        $this->text = $text;
    }

    public function dump()
    {
        $this->put($this->text);
    }

}