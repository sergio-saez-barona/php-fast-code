<?php


namespace Ssaezba\PhpFastCode\Cdml;

class CdmlReferenceInitialization extends CdmlMemberInitialization
{
    public function __construct(string $name, bool $firstLevel = true)
    {
        parent::__construct($name, $firstLevel);

        $this->allow(CdmlObjectValue::class, CdmlObjectList::class);
    }

    function getAssignText(): string
    {
        return "<-";
    }
}