<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 18:18
 */

namespace ItiCps\Code\PlantUML;

use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\Facades\CodeFactory;

class PlantUMLMethod extends TextBlock
{
    use VisibilityTrait;

    private $name;
    private $parameters = [];
    private $return = "";
    private $prefix = "";

    /**
     * PlantUMLMethod constructor.
     * @param $name
     */
    public function __construct($name, $prefix = "")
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
     * @return PlantUMLMethod
     */
    public function setReturn($return) : PlantUMLMethod
    {
        $this->return = $return;
        return $this;
    }

    /**
     * @return string
     */
    public function getPrefix(): string
    {
        return $this->prefix;
    }

     /**
     * @param string $prefix
     * @return PlantUMLMethod
     */
    public function setPrefix(string $prefix): PlantUMLMethod
    {
        $this->prefix = $prefix;

        return $this;
    }

    public function addParameter($type)
    {
        $parameter = new PlantUMLParameter($type);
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
        $this->guessVisibility(); // Guess visibility if not set
       
        if ($this->getVisibility() != "") {
            Buffer::put("{$this->getVisibilitySymbol()} ", false);
        }

        if ($this->prefix != "") {
            Buffer::put("{$this->prefix} ", false);
        }

        // Method name and parameters
        Buffer::put("{$this->name}(", false);
        $this->putParameters();
      
        // Return name, if any
        if ($this->return != "") {
            Buffer::put("): {$this->return}");
        }
        else {
            Buffer::put(")");
        }
    }
}