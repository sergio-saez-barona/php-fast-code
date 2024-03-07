<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 18:26
 */

namespace ItiCps\Code\Php;

use ItiCps\Code\Core\Expression;

class PhpParameter extends Expression
{
    private string $name;
    private string $type = "";
    private string $value = "";
    private bool $isString = false;

    /**
     * PhpParameter constructor.
     * @param string $name
     * @param string $type
     * @param string $value
     * @param bool $isString
     */
    public function __construct(string $name, string $type = "", string $value = "", bool $isString = false)
    {
        $this->name = $name;
        $this->type = $type;
        $this->value = $value;
        $this->isString = $isString;
    }

    /**
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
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
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }

    /**
     * @param string $value
     * @return PhpParameter
     */
    public function setValue(string $value): static
    {
        $this->value = $value;
        return $this;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return bool
     */
    public function isString(): bool
    {
        return $this->isString;
    }

    /**
     * @param bool $isString
     * @return PhpParameter
     */
    public function setIsString(bool $isString): static
    {
        $this->isString = $isString;
        return $this;
    }

    /**
     * @return string
     */
    public function toString(): string
    {
        $str = "";
        if ($this->getType() != "") {
            $str .= "{$this->getType()} ";
        }

        $str .= "\$" . $this->getName();

        if ($this->getValue() != "") {
            if (($this->isString() || $this->getType() == "string")) {
                $value = trim($this->getValue(), '"');
                $str .= " = '$value'" ;
            } else {
                $str .= " = {$this->getValue()}";
            }
        }

        return $str;
    }
}