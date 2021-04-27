<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 8/10/17
 * Time: 20:15
 */

namespace ItiCps\Code\Typescript;


class TSClassConstructor extends TSNode
{
    private $superParameters = "";
    private $abstract = false;

    /**
     * @param mixed $superParameters
     */
    public function setSuperParameters($superParameters)
    {
        $this->superParameters = $superParameters;
    }

    public function setAbstract($abstract)
    {
        $this->abstract = $abstract;
    }

    public function dump()
    {
        Buffer::put(" ");
        Buffer::put("constructor (eId: string, container: string, eType: string". ( ($this->abstract) ? "" : " = null") .") {");

        Buffer::tab();
        if ($this->superParameters && !$this->abstract) {
            Buffer::put("super(eId, container, eType != null ? eType : {$this->superParameters});");
        } else {
            Buffer::put("super(eId, container, eType);");
        }

        parent::dump();
        Buffer::untab();

        Buffer::put("}");
    }


}