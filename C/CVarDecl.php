<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:10
 */

namespace ItiCps\Support\Code\C;

use ItiCps\Support\Code\Expression;

class CVarDecl extends CSentence
{
    private $varname = "";
    private $type = "";
    private $value = "";

    /**
     * CVarDecl constructor.
     * @param string $varname
     * @param string $type
     * @param string $value
     */
    public function __construct($varname, $type = "", $value = null)
    {
        parent::__construct("");

        $this->varname = $varname;
        $this->type = $type;
        $this->value = $value;
    }

    /**
     * @return string
     */
    public function getVarname()
    {
        return $this->varname;
    }

    /**
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * @param string $type
     * @return CVarDecl
     */
    public function setType($type)
    {
        $this->type = $type;
        return $this;
    }

    /**
     * @param string $value
     * @return CVarDecl
     */
    public function setValue($value)
    {
        $this->value = $value;
        return $this;
    }

    public function dump()
    {
        if ($this->type == "") {
            throw new \Exception("Variable '{$this->varname}' declaration has no type assigned");
        }

        if (!is_null($this->value)) {
            $value = ($this->value instanceof Expression) ? $this->value->toString() : $this->value;
            $this->setSentence("{$this->type} {$this->varname} = {$value}");
        } else {
            $this->setSentence("{$this->type} {$this->varname}");
        }

        parent::dump();
    }

}