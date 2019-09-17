<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 18:26
 */

namespace ItiCps\Support\Code\Php;

use ItiCps\Support\Code\Expression;

class PhpParameter extends Expression
{
    private $name;
    private $type = null;
    private $value = null;
    private $isString = false;

    /**
     * PhpParameter constructor.
     * @param $name
     * @param $type
     * @param $value
     * @param bool $isString
     */
    public function __construct($name, $type = "", $value = "", $isString = false)
    {
        $this->name = $name;
        $this->type = $type;
        $this->value = $value;
        $this->isString = $isString;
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
     */
    public function setType($type)
    {
        $this->type = $type;
        return $this;
    }

    /**
     * @return string
     */
    public function getValue()
    {
        return $this->value;
    }

    /**
     * @param string $value
     */
    public function setValue($value)
    {
        $this->value = $value;
        return $this;
    }

    /**
     * @return mixed
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * @return bool
     */
    public function isString()
    {
        return $this->isString;
    }

    /**
     * @param bool $isString
     */
    public function setIsString($isString)
    {
        $this->isString = $isString;
    }

    public function toString()
    {
        $str = "";
        if ($this->getType() != "") {
            $str .= "{$this->getType()} ";
        }

        $str .= "\$".$this->getName();

        if ($this->getValue() != "") {
            $value = $this->getValue();
            $str .= ($this->isString() || $this->getType() == "string")
                ? " = '$value'" : " = $value";
        }

        return $str;
    }
}