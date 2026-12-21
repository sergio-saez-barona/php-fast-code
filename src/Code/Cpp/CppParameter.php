<?php

namespace Ssaezba\PhpFastCode\Cpp;

use Ssaezba\PhpFastCode\C\CParameter;

class CppParameter extends CParameter
{
    private ?string $defaultValue = null;
    private bool $isString = false;

    public function __construct(string $name, string $type = "", ?string $defaultValue = null, bool $isString = false)
    {
        parent::__construct($name, $type);
        $this->defaultValue = $defaultValue;
        $this->isString = $isString;
    }

    public function setDefaultValue(?string $defaultValue, bool $isString = false): static
    {
        $this->defaultValue = $defaultValue;
        $this->isString = $isString;
        return $this;
    }

    public function toString(): string
    {
        $str = parent::toString();

        if (!is_null($this->defaultValue)) {
            if ($this->isString) {
                $value = trim($this->defaultValue, '"');
                $str .= " = \"{$value}\"";
            } else {
                $str .= " = {$this->defaultValue}";
            }
        }

        return $str;
    }
}
