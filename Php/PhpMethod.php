<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 18:18
 */

namespace ItiCps\Support\Code\Php;


class PhpMethod extends PhpBlock
{
    use VisibilityTrait;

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
        $parameter = $this->createBlock("PhpParameter", [$name, $type, $value, $isString]);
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
        $this->guessVisibility();

        // Visibility, if any
        if ($this->getVisibility() != "") {
            $this->put("{$this->getVisibility()} ", false);
        }

        // Method name and parameters
        $this->put("function {$this->name}(", false);
        $this->putParameters();
        $this->write(")", ($this->return == ""));

        // Return name, if any
        if ($this->return != "") {
            $this->put(": {$this->return}");
        }

        $this->put("{");
        $this->tab();

        parent::dump();

        $this->untab();
        $this->put("}");
        $this->emptyline();
    }

}