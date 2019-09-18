<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 19/10/17
 * Time: 10:27
 */

namespace ItiCps\Code\Plain;

use ItiCps\Code\FinalNode;

class Untab extends FinalNode
{
    public function dump()
    {
        $this->untab();
    }

}