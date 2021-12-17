<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 18:18
 */

namespace ItiCps\Code\Python;

use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\Facades\CodeFactory;

class PyFunction extends TextBlock
{
    private $name;
    private $parameters = [];
    protected $decorators = [];

    /**
     * PyFunction constructor.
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

    public function addParameter($name, $value = "")
    {
        $parameter = new PyParameter($name, $value);
        $this->parameters[] = $parameter;
        
        return $parameter;
    }

    protected function putParameters()
    {
        $hasSelfParameter = true;
        if (count($this->decorators) > 0) {
            foreach ($this->decorators as $decorator) {
                if($decorator === "@staticmethod") {
                    $hasSelfParameter = false;
                    break;
                }
            }
        }

        if (!$hasSelfParameter && count($this->parameters) == 0)
            return;

        $list = [];
        if($hasSelfParameter) {
            $list[] = "self";
        }
        foreach ($this->parameters as $parameter) {
            $list[] = $parameter->toString();
        }
        Buffer::write(implode(", ", $list), false);
    }

     /**
     * @param string $decorator
     * @return PyFunction
     */
    public function addDecorator($decorator): PyFunction
    {
        $this->decorators[$decorator] = $decorator;
        return $this;
    }


    public function dump()
    {
        if (count($this->decorators) > 0) {
            foreach ($this->decorators as $decorator) {
                Buffer::put($decorator);
            }
        }

        // Method name and parameters
        Buffer::put("def {$this->name}(", false);
        $this->putParameters();
        Buffer::write("):");

        Buffer::tab();

        parent::dump();

        Buffer::untab();
    }
}