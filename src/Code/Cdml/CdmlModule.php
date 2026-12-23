<?php

namespace Ssaezba\PhpFastCode\Cdml;

use Ssaezba\PhpFastCode\Facades\Buffer;

class CdmlModule extends CdmlNamedElement
{
    public function __construct(string $name)
    {
        parent::__construct($name);
    }

    public function dump(): void
    {
        Buffer::put("module {$this->name}");
    }
}