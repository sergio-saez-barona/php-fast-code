<?php

namespace ItiCps\Code\Ada;

use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

class AdaPackageBody extends TextBlock
{
    public static array $sections = [
        "<default>" => "Package body declarations and subprogram implementations"
    ];

    protected string $name;

    public function __construct(string $name)
    {
        parent::__construct();

        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function dump(): void
    {
        Buffer::put("package body {$this->name} is");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("end {$this->name};");
    }
}
