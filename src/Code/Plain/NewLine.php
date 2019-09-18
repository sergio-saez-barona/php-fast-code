<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 21/07/18
 * Time: 0:25
 */

namespace ItiCps\Code\Plain;

use ItiCps\Code\FinalNode;

class NewLine extends FinalNode
{
    public function dump()
    {
        $this->emptyline();
    }
}