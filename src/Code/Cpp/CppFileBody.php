<?php


namespace ItiCps\Code\Cpp;

class CppFileBody extends CFileBody
{
    public function __construct(string $name)
    {
        parent::__construct($name, "cpp");
    }
}