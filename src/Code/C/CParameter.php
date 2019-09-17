<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 20/10/17
 * Time: 20:03
 */

namespace ItiCps\Support\Code\C;


use ItiCps\Support\Code\Expression;

class CParameter extends Expression
{
    private $name;
    private $type;

    /**
     * CParameter constructor.
     * @param $name
     * @param $type
     */
    public function __construct($name, $type = "")
    {
        $this->name = $name;
        $this->type = $type;
    }

    /**
     * @return mixed
     */
    public function getName()
    {
        return $this->name;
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
     * @return CParameter
     */
    public function setType($type)
    {
        $this->type = $type;
        return $this;
    }

    public function toString()
    {
        return "{$this->type} {$this->name}";
    }

}