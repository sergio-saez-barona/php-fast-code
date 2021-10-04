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
     * CppEnumClass constructor.
     * @param string $name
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
    public function setNamespace($namespace)
    {
        $this->namespace = $namespace;

        return $this;
    }

    /**
     * @param string $value
     * @return CppClass
     */
    public function addValue($value)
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

        Buffer::put("enum class {$this->name} {");
        Buffer::tab();

        $len = count($this->values);
        foreach ($this->values as $value) {
            Buffer::put($value, false);
            if($len > 1) {
                Buffer::put(",");
            }
            else {
                Buffer::put("");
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
