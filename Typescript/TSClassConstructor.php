<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 8/10/17
 * Time: 20:15
 */

namespace ItiCps\Support\Code\Typescript;


class TSClassConstructor extends TSBlock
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
        $this->put(" ");
        $this->put("constructor (eId: string, container: string, eType: string". ( ($this->abstract) ? "" : " = null") .") {");

        $this->tab();
        if ($this->superParameters && !$this->abstract) {
            $this->put("super(eId, container, eType != null ? eType : {$this->superParameters});");
        } else {
            $this->put("super(eId, container, eType);");
        }

        parent::dump();
        $this->untab();

        $this->put("}");
    }


}