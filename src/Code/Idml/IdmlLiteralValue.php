<?php


namespace Ssaezba\PhpFastCode\Idml;


use Ssaezba\PhpFastCode\Facades\Buffer;

class IdmlLiteralValue extends IdmlInitializationValue
{
    private string $value = "";

    public function setNumberValue($value): void
    {
        $this->value = strval($value);
    }

    public function setIdentifierValue($value): void
    {
        $this->value = strval($value);
    }

    public function setTypeExpressionValue($value): void
    {
        $this->value = "@" . ltrim($value, "@");
    }

    public function setStringValue(string $value): void
    {
        $this->value = "\"$value\"";
    }

    public function dump(): void
    {
        Buffer::put($this->value, false);
    }

}