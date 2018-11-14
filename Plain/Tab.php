<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 19/10/17
 * Time: 10:26
 */

namespace ItiCps\Support\Code\Plain;

use ItiCps\Support\Code\Block;

class Tab extends Block
{
    public function dump()
    {
        $this->tab();
    }

    public function add($block)
    {
        throw new \Exception("Tab blocks cannot have any content");
    }
    
}