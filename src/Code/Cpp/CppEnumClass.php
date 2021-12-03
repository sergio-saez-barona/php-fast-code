<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:34
 */

namespace ItiCps\Code\Cpp;

use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

class CppEnumClass extends TextBlock
{

    private $name = "";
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
     * @param string $value
     * @return CppEnumClass
     */
    public function addValue($value)
    {
        $this->values[$value] = $value;

        return $this;
    }


    public function dump()
    {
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

        if(count($this->values)) {
            Buffer::emptyline();
        }

        parent::dump();

        Buffer::untab();
        Buffer::put("};");
    }
}
