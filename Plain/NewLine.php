<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 21/07/18
 * Time: 0:25
 */

namespace ItiCps\Support\Code;

class NewLine extends Block
{
    public function dump()
    {
        $this->emptyline();
    }

    public function add($block)
    {
        throw \Exception("EmptyLine blocks cannot have any content");
    }

}