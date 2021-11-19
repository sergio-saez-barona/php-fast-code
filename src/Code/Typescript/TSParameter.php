<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 20/10/17
 * Time: 20:03
 */

namespace ItiCps\Code\Typescript;


use ItiCps\Code\Core\Expression;

class TSParameter extends Expression
{
    /** @var string $name */
    private $name;
    /** @var string $type */
    private $type;

    /**
     * TSParameter constructor.
     * @param $name
     * @param $type
     */
    public function __construct(string $name, string $type)
    {
        $this->name = $name;
        $this->type = $type;
    }

    /**
     * @return string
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

    public function toString()
    {
        return "{$this->name}: {$this->type}";
    }

}