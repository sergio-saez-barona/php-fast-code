<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:34
 */

namespace ItiCps\Code\Cpp;

use ItiCps\Code\Core\Text;
use ItiCps\Code\Facades\Buffer;

class CppEnumClass extends Text
{

    private $name = "";
    private $namespace = "";
    private $values = [];

    /**
     * PhpClass constructor.
     * @param string $name
     * @param string $superclass
     */
    public function __construct($name)
    {
        parent::__construct();

        $this->name = $name;
    }

    /**
     * @param string $namespace
     * @return CppClass
     */
    public function setNamespace($namespace): CppEnumClass
    {
        $this->namespace = $namespace;

        return $this;
    }

    /**
     * @param string $value
     * @return CppClass
     */
    public function addEnumValue($value): CppEnumClass
    {
        $this->values[$value] = $value;

        return $this;
    }


    public function dump()
    {
        if ($this->namespace != "") {
            Buffer::put("namespace {$this->namespace} {");
            Buffer::emptyline();
        }

        Buffer::put("enum class {$this->name}", false);
        Buffer::put("{");
        Buffer::tab();

        $len=count($$this->values);
        foreach ($this->values as $value) {
            if($len > 1) {
                Buffer::put("{$value},");
            }
            else {
                Buffer::put($value);
            }
            $len--;
        }

        Buffer::untab();
        Buffer::put("};");

        if ($this->namespace != "") {
            Buffer::emptyline();
            Buffer::put("}");
        }
    }
}
