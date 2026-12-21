<?php

namespace Ssaezba\PhpFastCode\Cpp;

use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

class CppInclude extends Text
{
    private string $path;
    private bool $system;

    public function __construct(string $path, bool $system = false)
    {
        $this->path = $path;
        $this->system = $system;
    }

    public function dump(): void
    {
        if ($this->system) {
            Buffer::put("#include <{$this->path}>");
        } else {
            Buffer::put("#include \"{$this->path}\"");
        }
    }
}
