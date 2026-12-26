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
 * Date: 17/11/17
 * Time: 18:26
 */

namespace Ssaezba\PhpFastCode\Python;

use Ssaezba\PhpFastCode\Core\Expression;

class PyParameter extends Expression
{
    private $name;
    private $type = null;
    private $value = null;

    /**
     * PyParameter constructor.
     * @param string $name
     * @param string $value
     */
    public function __construct(string $name, string $value = "")
    {
        $this->name = $name;
        $this->value = $value;
    }

    /**
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }

    /**
     * @param string $value
     * @return PyParameter
     */
    public function setValue(string $value): static
    {
        $this->value = $value;
        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function toString(): string
    {
        $str = $this->getName();

        if ($this->getValue() != "") {
            $value = $this->getValue();
            $str .= " = $value";
        }

        return $str;
    }
}