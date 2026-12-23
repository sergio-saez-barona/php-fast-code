<?php


namespace Ssaezba\PhpFastCode\Cdml;

class CdmlAttributeInitialization extends CdmlMemberInitialization
{
    public function __construct(string $name)
    {
        parent::__construct($name);

        $this->allow(CdmlLiteralValue::class, CdmlDatatypeValue::class, CdmlAttributeList::class);
    }

    function getAssignText(): string
    {
        return "=";
    }
}