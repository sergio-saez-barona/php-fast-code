<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 19/10/17
 * Time: 10:26
 */

namespace ItiCps\Support\Code\Plain;

use ItiCps\Support\Code\FinalNode;

class Tab extends FinalNode
{
    public function dump()
    {
        $this->tab();
    }
}