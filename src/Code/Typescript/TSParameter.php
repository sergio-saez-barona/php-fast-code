<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 20/10/17
 * Time: 20:03
 */

namespace Ssaezba\PhpFastCode\Typescript;


use Ssaezba\PhpFastCode\Core\Expression;

class TSParameter extends Expression
{
    private string $name;
    private string $type;

    /**
     * TSParameter constructor.
     * @param string $name
     * @param string $type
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

    public function toString(): string
    {
        return "{$this->name}: {$this->type}";
    }

}