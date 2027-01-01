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
 * Time: 18:26
 */

namespace Ssaezba\PhpFastCode\PlantUml;

use Ssaezba\PhpFastCode\Core\Expression;

class PlantUmlParameter extends Expression
{
    /** @var string $name */
    private $name;
    /** @var string $type */
    private $type;

    /**
     * PlantUmlParameter constructor.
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
     * @return PlantUmlParameter
     */
    public function setType(string $type)
    {
        $this->type = $type;
        return $this;
    }

    public function toString()
    {
        if($this->name) {
            return "{$this->name}: {$this->type}";
        }

        return $this->type;
    }
}