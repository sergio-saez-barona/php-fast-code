<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 19/10/17
 * Time: 10:27
 */

namespace ItiCps\Support\Code\Plain;

use ItiCps\Support\Code\Block;

class Untab extends Block
{
    public function dump()
    {
        $this->untab();
    }

    public function add($block)
    {
        throw new \Exception("Untab blocks cannot have any content");
    }

}