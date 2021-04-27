<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 18:18
 */

namespace ItiCps\Code\Php;


class PhpFunction extends PhpNode
{
    private $name;
    private $parameters = [];
    private $return = "";

    /**
     * CFunction constructor.
     * @param $name
     */
    public function __construct($name)
    {
        parent::__construct();

        $this->name = $name;
    }

    /**
     * @return mixed
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * @param string $return
     * @return PhpMethod
     */
    public function setReturn($return)
    {
        $this->return = $return;
        return $this;
    }

    public function addParameter($name, $type = "", $value = "", $isString = false)
    {
        $parameter = $this->createNode("PhpParameter", [$name, $type, $value, $isString]);
        $this->parameters[] = $parameter;
        
        return $parameter;
    }

    protected function putParameters()
    {
        if (count($this->parameters) == 0)
            return;

        $list = [];
        foreach ($this->parameters as $parameter) {
            $list[] = $parameter->toString();
        }
        $this->write(implode(", ", $list), false);
    }

    public function dump()
    {
        // Method name and parameters
        Buffer::put("function {$this->name}(", false);
        Buffer::putParameters();
        $this->write(")", ($this->return == ""));

        // Return name, if any
        if ($this->return != "") {
            Buffer::put(": {$this->return}");
        }

        Buffer::put("{");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
        Buffer::emptyline();
    }

}