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

namespace Ssaezba\PhpFastCode\C;


use Ssaezba\PhpFastCode\Core\Expression;

class CParameter extends Expression
{
    private string $name;
    private string $type;

    /**
     * CParameter constructor.
     * @param string $name
     * @param string $type
     */
    public function __construct(string $name, string $type = "")
    {
        $this->name = $name;
        $this->type = $type;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getType(): string
    {
        return $this->type;
    }

    /**
     * Sets the type of this parameter
     * 
     * @param string $type
     * @return CParameter
     */
    public function setType(string $type): static
    {
        $this->type = $type;
        return $this;
    }

    public function toString(): string
    {
        if ($this->name) {
            return "{$this->type} {$this->name}";
        }

        return $this->type;
    }

}