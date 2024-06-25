<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:57
 */

namespace ItiCps\Code\Php;


use ItiCps\Code\C\CVarDecl;
use ItiCps\Utilities\Str;

class PhpConst extends CVarDecl
{
    use VisibilityTrait;

    public function __construct($name, $visibility = "", $value = null)
    {
        parent::__construct(Str::upper($name), trim($visibility. " const"), $value);
    }

    public function getName(): string
    {
        return parent::getVarname();
    }

    public function dump()
    {
        $this->guessVisibility(); // Guess visibility if not set

        if ($this->getType() == "") {
            $this->setType($this->getVisibility());
        }
        parent::dump();
    }

}