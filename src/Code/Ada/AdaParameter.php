<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Ada;

use Ssaezba\PhpFastCode\Core\Expression;

class AdaParameter extends Expression
{
    private string $name;
    private string $type;
    private string $mode; // "in", "out", "in out", or ""
    private ?string $defaultValue = null;
    private bool $isString = false;

    public function __construct(string $name, string $type = "", string $mode = "", ?string $defaultValue = null, bool $isString = false)
    {
        $this->name = $name;
        $this->type = $type;
        $this->mode = $mode;
        $this->defaultValue = $defaultValue;
        $this->isString = $isString;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }

    public function getMode(): string
    {
        return $this->mode;
    }

    public function setMode(string $mode): self
    {
        $this->mode = $mode;
        return $this;
    }

    public function setDefaultValue(?string $defaultValue, bool $isString = false): self
    {
        $this->defaultValue = $defaultValue;
        $this->isString = $isString;
        return $this;
    }

    public function toString()
    {
        $modeStr = ($this->mode != "" && $this->mode != "in") ? "{$this->mode} " : "";

        if ($this->name) {
            $str = "{$this->name} : {$modeStr}{$this->type}";
        } else {
            $str = $this->type;
        }

        if (!is_null($this->defaultValue)) {
            if ($this->isString) {
                $value = trim($this->defaultValue, '"');
                $str .= " := \"{$value}\"";
            } else {
                $str .= " := {$this->defaultValue}";
            }
        }

        return $str;
    }
}
