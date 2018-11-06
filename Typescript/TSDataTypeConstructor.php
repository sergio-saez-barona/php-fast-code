<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 10/10/17
 * Time: 10:42
 */

namespace ItiCps\Support\Code\Typescript;

class TSDataTypeConstructor extends TSBlock
{
    private $superParameters = "";

    /**
     * @param mixed $superParameters
     */
    public function setSuperParameters($superParameters)
    {
        $this->superParameters = $superParameters;
    }

    public function dump()
    {
        if ($this->hasContents()) {
            $this->put(" ");
            $this->put("constructor () {");

            $this->tab();
            if ($this->superParameters) {
                $this->put("super({$this->superParameters});");
            }

            parent::dump();
            $this->untab();

            $this->put("}");
        }
    }

}