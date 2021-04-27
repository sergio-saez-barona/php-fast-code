<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 10/10/17
 * Time: 10:42
 */

namespace ItiCps\Code\Typescript;

class TSDataTypeConstructor extends TSNode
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
            Buffer::put(" ");
            Buffer::put("constructor () {");

            Buffer::tab();
            if ($this->superParameters) {
                Buffer::put("super({$this->superParameters});");
            }

            parent::dump();
            Buffer::untab();

            Buffer::put("}");
        }
    }

}