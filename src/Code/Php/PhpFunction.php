<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 18:18
 */

namespace ItiCps\Code\Php;

use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\Facades\CodeFactory;

class PhpFunction extends TextBlock
{
    private $name;
    protected $hasBody = false;
    private $parameters = [];
    private $return = "";
    private $prefix = "";

    /**
     * PhpFunction constructor.
     * @param $name
     */
    public function __construct($name, $functionDefinition = true)
    {
        parent::__construct();

        $this->name = $name;
        $this->hasBody = $functionDefinition;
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
     * @return PhpFunction
     */
    public function setReturn($return) : PhpFunction
    {
        $this->return = $return;
        return $this;
    }

     /**
     * @param string $prefix
     * @return PhpFunction
     */
    public function setPrefix($prefix) : PhpFunction
    {
        $this->prefix = $prefix;
        return $this;
    }

    public function addParameter($name, $type = "", $value = "", $isString = false)
    {
        $parameter = new PhpParameter($name, $type, $value, $isString);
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
        Buffer::write(implode(", ", $list), false);
    }

    public function dump()
    {
        // Prefix, if any
        if ($this->prefix != "") {
            Buffer::put("{$this->prefix} ", false);
        }

        // Method name and parameters
        Buffer::put("function {$this->name}(", false);
        $this->putParameters();
        Buffer::write(")", false);

        // Return name, if any
        if ($this->return != "") {
            Buffer::put(": {$this->return}", false);
        }

        if ($this->hasBody) {
            Buffer::emptyline();
            Buffer::put("{");
            Buffer::tab();
    
            parent::dump();
    
            Buffer::untab();
            Buffer::put("}");
            Buffer::emptyline();
        } else {
            Buffer::put(";");
        }
    }
}