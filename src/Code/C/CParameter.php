<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 20/10/17
 * Time: 20:03
 */

namespace ItiCps\Code\C;


use ItiCps\Code\Core\Expression;

class CParameter extends Expression
{
    /** @var string $name */
    private $name;
    /** @var string $type */
    private $type;

    /**
     * CParameter constructor.
     * @param $name
     * @param $type
     */
    public function __construct(string $name, string $type = "")
    {
        $this->name = $name;
        $this->type = $type;
    }

    /**
     * @return mixed
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * Sets the type of this parameter
     * 
     * @param string $type
     * @return CParameter
     */
    public function setType(string $type)
    {
        $this->type = $type;
        return $this;
    }

    public function toString()
    {
        if($this->name) {
            return "{$this->type} {$this->name}";
        }

        return $this->type;
    }

}