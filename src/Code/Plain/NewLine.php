<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 21/07/18
 * Time: 0:25
 */

namespace ItiCps\Support\Code\Plain;

use ItiCps\Support\Code\FinalNode;

class NewLine extends FinalNode
{
    public function dump()
    {
        $this->emptyline();
    }
}