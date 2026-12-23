<?php

namespace Ssaezba\PhpFastCode\Cdml;

use Ssaezba\PhpFastCode\Facades\Buffer;

class CdmlObjectValue extends CdmlDatatypeValue
{
    private string $type;

    public function __construct(string $type)
    {
        parent::__construct();

        $this->type = $type;

        $this->allow(CdmlAttributeInitialization::class, CdmlReferenceInitialization::class);
    }

    public function dump(): void
    {
        Buffer::put("{$this->type} ", false);
        parent::dump();
    }

}