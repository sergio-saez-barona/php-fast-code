<?php

namespace ItiCps\Code\Cpp;

class CppFileSpec extends CFCFileSpecile
{
    /**
     * CppFileSpec constructor.
     */
    public function __construct(string $name)
    {
        parent::__construct($name, "hpp");
    }
}