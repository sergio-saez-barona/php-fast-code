<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 6/10/17
 * Time: 12:39
 */

namespace ItiCps\Support\Code\Typescript;

use ItiCps\Support\Code\Block;

class TSClass extends TSNamedElement
{
    private $imports;
    private $abstract = false;
    private $parentClass = "";
    private $constructor;

    /**
     * @param mixed $imports
     */
    public function setImports(Block $imports)
    {
        $this->imports = $imports;
    }

    /**
     * @param bool $abstract
     */
    public function setAbstract($abstract)
    {
        $this->abstract = $abstract;
    }

    /**
     * @param string $parentClass
     */
    public function setParentClass($parentClass)
    {
        $this->parentClass = $parentClass;
    }

    /**
     * @param TSClassConstructor $constructor
     */
    public function setConstructor(TSClassConstructor $constructor)
    {
        $this->constructor = $constructor;
    }


    public function dump()
    {
        $this->imports->dump();
        $this->put();

        $extends= "";
        if ($this->parentClass) {
            $extends = " extends {$this->parentClass}";
        }
        $abstract = "";
        if ($this->abstract) {
            $abstract = "abstract ";
        }
        $this->put("export {$abstract}class {$this->getName()}$extends {");

        $this->tab();
        parent::dump();
        $this->constructor->dump();
        $this->untab();

        $this->put("}");
    }

}