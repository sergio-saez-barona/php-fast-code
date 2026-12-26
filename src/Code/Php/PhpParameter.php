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

namespace Ssaezba\PhpFastCode\Php;

use Ssaezba\PhpFastCode\Core\Expression;

class PhpParameter extends Expression
{
    private string $name;
    private string $type;
    private ?string $value;
    private bool $isString;

    /**
     * PhpParameter constructor.
     * @param string $name
     * @param string $type
     * @param string|null $value
     * @param bool $isString
     */
    public function __construct(string $name, string $type = "", ?string $value = null, bool $isString = false)
    {
        $this->name = $name;
        $this->type = $type;
        $this->value = $value;
        $this->isString = $isString;
    }

    /**
     * @param string $type
     * @return static
     */
    public function setType(string $type): static
    {
        $this->type = $type;
        return $this;
    }

    /**
     * @param string $value
     * @param bool $isString
     * @return PhpParameter
     */
    public function setValue(string $value, bool $isString = false): static
    {
        $this->value = $value;
        $this->isString = $isString;

        return $this;
    }

    /**
     * @return string
     */
    public function toString(): string
    {
        $str = "";
        if (!empty($this->type)) {
            $str .= "{$this->type} ";
        }

        $str .= "\$" . $this->name;

        if (!is_null($this->value)) {
            if (($this->isString)) {
                $value = trim($this->value, '"');
                $str .= " = '$value'" ;
            } else {
                $str .= " = {$this->value}";
            }
        }

        return $str;
    }
}