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
    
    private $prefix = "";

    /**
     * @param string $prefix
     * @return PhpMethod
     */
    public function setPrefix($prefix): PhpMethod
    {
        $this->prefix = $prefix;

        return $this;
    }

    public function dump()
    {
        if ($this->prefix != "") {
            Buffer::put("{$this->prefix} ", false);
        }

        parent::dump();
    }

}