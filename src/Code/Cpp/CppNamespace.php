<?php

namespace Ssaezba\PhpFastCode\Cpp;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;

class CppNamespace extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to the namespace body"
    ];

    private string $name;

    /**
     * CppNamespace constructor.
     * @param string $name
     */
    public function __construct(string $name)
    {
        parent::__construct();

        $this->name = $name;
    }

    public function dump(): void
    {
        $name = Expression::string($this->name);

        Buffer::put("namespace {$name} {");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }

}