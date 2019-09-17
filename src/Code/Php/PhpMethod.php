<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 18:18
 */

namespace ItiCps\Support\Code\Php;


class PhpMethod extends PhpFunction
{
    use VisibilityTrait;

    public function dump()
    {
        $this->guessVisibility();

        // Visibility, if any
        if ($this->getVisibility() != "") {
            $this->put("{$this->getVisibility()} ", false);
        }

        parent::dump();
    }

}