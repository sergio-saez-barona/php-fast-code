<?php

namespace Ssaezba\PhpFastCode\Idml;

class IdmlObjectList extends IdmlAttributeList
{
    public function __construct()
    {
        parent::__construct();

        $this->allow(IdmlObjectValue::class);
    }
}