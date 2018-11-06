<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 6/10/17
 * Time: 13:39
 */

namespace ItiCps\Support\Code\Typescript;


use ItiCps\Support\Code\Block;

class TSDataType extends TSNamedElement
{
    private $imports;
    private $constructor;

    /**
     * @param mixed $imports
     */
    public function setImports(Block $imports)
    {
        $this->imports = $imports;
    }

    /**
     * @param TSDataTypeConstructor $constructor
     */
    public function setConstructor(TSDataTypeConstructor $constructor)
    {
        $this->constructor = $constructor;
    }

    public function dump()
    {
        $this->imports->dump();
        $this->put();

        $this->put("export class {$this->getName()} {");

        $this->tab();
        parent::dump();
        $this->constructor->dump();
        $this->untab();

        $this->put("}");
    }

}