<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:10
 */

namespace ItiCps\Code\C;

use ItiCps\Code\Core\Text;
use ItiCps\Code\Facades\Buffer;

class CStructDecl extends Text
{
    private $varname = "";
    private $type = "";
    private $values = [];

    /**
     * CStructDecl constructor.
     * @param string $varname
     * @param string $type
     */
    public function __construct($varname, $type = "")
    {
        parent::__construct();

        $this->varname = $varname;
        $this->type = $type;
    }

    /**
     * @return string
     */
    public function getVarname(): string
    {
        return $this->varname;
    }

    /**
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @param string $type
     * @return CVarDecl
     */
    public function setType(string $type)
    {
        $this->type = $type;

        return $this;
    }

     /**
     * @param string $value
     * @return CppClass
     */
    public function addValue($value)
    {
        $this->values[] = $value;

        return $this;
    }

    public function dump()
    {
        if ($this->type == "") {
            throw new \Exception("Struct '{$this->varname}' declaration has no type");
        }

        if (!is_null($this->value)) {
            Buffer::put("{$this->type} {$this->varname} = {");
            Buffer::tab();
    
            $len=count($this->values);
            foreach ($this->values as $value) {
                $implodedValue = implode(",", $value);
                Buffer::put("{ {$implodedValue} }", false);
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
        } else {
            Buffer::put("{$this->type} {$this->varname}");
        }

        parent::dump();
    }

}