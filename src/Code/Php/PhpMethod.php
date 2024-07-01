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
    
    private string $prefix = "";

    /**
     * @param string $prefix
     * @return static
     */
    public function setPrefix(string $prefix): static
    {
        $this->prefix = $prefix;

        return $this;
    }

    public function dump(): void
    {
        if (!empty($this->getVisibility())) {
            Buffer::put("{$this->getVisibility()} ", false);
        }

        if (!empty($this->prefix)) {
            Buffer::put("{$this->prefix} ", false);
        }

        parent::dump();
    }

}