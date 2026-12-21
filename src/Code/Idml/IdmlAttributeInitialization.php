<?php


namespace Ssaezba\PhpFastCode\Idml;

class IdmlAttributeInitialization extends IdmlMemberInitialization
{
    public function __construct(string $name)
    {
        parent::__construct($name);

        $this->allow(IdmlLiteralValue::class, IdmlDatatypeValue::class, IdmlAttributeList::class);
    }

    function getAssignText(): string
    {
        return "=";
    }
}