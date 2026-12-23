<?php

namespace Ssaezba\PhpFastCode\Cdml;

class CdmlObjectList extends CdmlAttributeList
{
    public function __construct()
    {
        parent::__construct();

        $this->allow(CdmlObjectValue::class);
    }
}