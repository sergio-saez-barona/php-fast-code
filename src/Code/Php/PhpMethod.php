<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 18:18
 */

namespace ItiCps\Code\Php;

use ItiCps\Code\Facades\Buffer;

class PhpMethod extends PhpFunction
{
    use VisibilityTrait;

    public function dump()
    {
        $this->guessVisibility();

        // Visibility, if any
        if ($this->getVisibility() != "") {
            Buffer::put("{$this->getVisibility()} ", false);
        }

        parent::dump();
    }

}