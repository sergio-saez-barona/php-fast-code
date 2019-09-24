<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 20/10/17
 * Time: 19:43
 */

namespace ItiCps\Code\C;

use ItiCps\Code\Core\Node;

class CFunction extends Node
{
    private $name;
    private $hasBody = false;
    private $parameters = [];
    private $return = "void";

    /**
     * CFunction constructor.
     * @param $name
     */
    public function __construct($name, $functionDefinition = false)
    {
        $this->name = $name;
        $this->hasBody = $functionDefinition;
    }

    /**
     * @param string $return
     * @return CFunction
     */
    public function setReturn($return): CFunction
    {
        $this->return = $return;

        return $this;
    }

    public function addParameter($name, $type = "")
    {
        $parameter = Factory::create("parameter", $name, $type);
        $this->parameters[] = $parameter;

        return $parameter;
    }

    public function add($node, ...$arguments): Node
    {
        if (!$this->hasBody) {
            throw new \Exception("Function declarations do not accept any nested element");
        }

        return parent::add($node, ...$arguments);
    }

    protected function putParameters($multiline = true)
    {
        if (count($this->parameters) == 0)
            return;

        if ($multiline) {
            Buffer::tab();
        }

        $list = [];
        foreach ($this->parameters as $parameter) {
            $list[] = $parameter->toString();
        }
        Buffer::put(implode(($multiline) ? ",\n" : ", ", $list), $multiline);

        if ($multiline) {
            Buffer::untab();
        }
    }

    public function dump()
    {
        Buffer::put("{$this->return} {$this->name} (", (count($this->parameters) > 0));
        Buffer::putParameters($this->hasBody);
        if ($this->hasBody) {
            Buffer::put(") {");
            Buffer::tab();

            parent::dump();

            Buffer::untab();
            Buffer::put("} /* end {$this->name} */");
        } else {
            Buffer::put(");");
        }
    }

}