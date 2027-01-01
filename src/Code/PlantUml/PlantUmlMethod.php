<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 18:18
 */

namespace Ssaezba\PhpFastCode\PlantUml;

use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Facades\CodeFactory;

class PlantUmlMethod extends TextBlock
{
    use VisibilityTrait;

    private $name;
    private $parameters = [];
    private $return = "";
    private $prefix = "";

    /**
     * PlantUmlMethod constructor.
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
     * @return PlantUmlMethod
     */
    public function setReturn($return) : PlantUmlMethod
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
     * @return PlantUmlMethod
     */
    public function setPrefix(string $prefix): PlantUmlMethod
    {
        $this->prefix = $prefix;

        return $this;
    }

    public function addParameter(string $name, string $type = "")
    {
        $parameter = new PlantUmlParameter($name, $type);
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

    public function dump(): void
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