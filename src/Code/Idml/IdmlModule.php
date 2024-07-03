<?php

namespace ItiCps\Code\Idml;

use ItiCps\Code\Facades\Buffer;

class IdmlModule extends IdmlNamedElement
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