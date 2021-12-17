<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 18:26
 */

namespace ItiCps\Code\Python;

use ItiCps\Code\Core\Expression;

class PyParameter extends Expression
{
    private $name;
    private $type = null;
    private $value = null;

    /**
     * PyParameter constructor.
     * @param $name
     * @param $value
     * @param bool $isString
     */
    public function __construct($name, $value = "")
    {
        $this->name = $name;
        $this->value = $value;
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

    public function toString()
    {
        $str = $this->getName();

        if ($this->getValue() != "") {
            $value = $this->getValue();
            $str .= " = $value";
        }

        return $str;
    }
}