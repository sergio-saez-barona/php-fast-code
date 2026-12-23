<?php

namespace Ssaezba\PhpFastCode\Idml;

use Ssaezba\PhpFastCode\Facades\Buffer;

class IdmlObjectValue extends IdmlDatatypeValue
{
    private string $type;

    public function __construct(string $type)
    {
        parent::__construct();

        $this->type = $type;

        $this->allow(IdmlAttributeInitialization::class, IdmlReferenceInitialization::class);
    }

    public function dump(): void
    {
        Buffer::put("{$this->type} ", false);
        parent::dump();
    }

}