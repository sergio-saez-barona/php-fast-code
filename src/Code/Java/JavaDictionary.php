<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:10
 */

namespace ItiCps\Code\Java;

use ItiCps\Code\Core\Text;
use ItiCps\Code\Facades\Buffer;

class JavaDictionary extends Text
{
    protected $varname = "";
    protected $type = "";
    protected $prefix = "";
    protected $values = [];

    /**
     * JavaDictionary constructor.
     * @param string $varname
     * @param string $type
     */
    public function __construct($varname, $type = "", $prefix = "")
    {
        parent::__construct();

        $this->varname = $varname;
        $this->type = $type;
        $this->prefix = $prefix;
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
     * @return string
     */
    public function getPrefix(): string
    {
        return $this->prefix;
    }

    /**
     * @param string $type
     * @return JavaDictionary
     */
    public function setType(string $type): JavaDictionary
    {
        $this->type = $type;

        return $this;
    }

     /**
     * @param string $prefix
     * @return JavaDictionary
     */
    public function setPrefix(string $prefix): JavaDictionary
    {
        $this->prefix = $prefix;

        return $this;
    }

     /**
     * @param string $value
     * @return JavaDictionary
     */
    public function addValue($value): JavaDictionary
    {
        $this->values[] = $value;

        return $this;
    }

    public function dump()
    {
        if ($this->type == "") {
            throw new \Exception("Struct '{$this->varname}' declaration has no type");
        }

        if($this->prefix != "") {
            Buffer::put("{$this->prefix} ", false);
        }

        Buffer::put("{$this->type} {$this->varname} = new {$this->type}() {{");
        Buffer::tab();

        $len = count($this->values);
        foreach ($this->values as $value) {
            $implodedValue = $value;
            if(is_array($value)) {
                $implodedValue = implode(", ", $value);
            }
            
            Buffer::put("put({$implodedValue});");
            $len--;
        }

        Buffer::untab();
        Buffer::put("}};");
    }
}