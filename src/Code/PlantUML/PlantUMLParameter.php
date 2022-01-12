<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 18:26
 */

namespace ItiCps\Code\PlantUML;

use ItiCps\Code\Core\Expression;

class PlantUMLParameter extends Expression
{
    private $type;

    /**
     * PlantUMLParameter constructor.
     * @param $type
     */
    public function __construct($type)
    {
        $this->type = $type;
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
     */
    public function setType($type)
    {
        $this->type = $type;
        return $this;
    }

    public function toString()
    {
        return $this->getType();
    }
}