<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 6/10/17
 * Time: 13:39
 */

namespace ItiCps\Code\Typescript;


use ItiCps\Code\Node;

class TSDataType extends TSNamedElement
{
    private $imports;
    private $constructor;

    /**
     * @param mixed $imports
     */
    public function setImports(Node $imports)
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
        Buffer::put();

        Buffer::put("export class {$this->getName()} {");

        Buffer::tab();
        parent::dump();
        $this->constructor->dump();
        Buffer::untab();

        Buffer::put("}");
    }

}