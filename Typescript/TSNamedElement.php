<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 6/10/17
 * Time: 12:40
 */

namespace ItiCps\Support\Code\Typescript;


class TSNamedElement extends TSBlock
{

    private $name;

    /**
     * TSNamedElement constructor.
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
     * @param mixed $name
     * @return TSNamedElement
     */
    public function setName($name)
    {
        $this->name = $name;

        return $this;
    }

}