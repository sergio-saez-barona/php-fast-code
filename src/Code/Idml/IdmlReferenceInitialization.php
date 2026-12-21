<?php


namespace Ssaezba\PhpFastCode\Idml;

class IdmlReferenceInitialization extends IdmlMemberInitialization
{
    public function __construct(string $name, bool $firstLevel = true)
    {
        parent::__construct($name, $firstLevel);

        $this->allow(IdmlObjectValue::class, IdmlObjectList::class);
    }

    function getAssignText(): string
    {
        return "<-";
    }
}