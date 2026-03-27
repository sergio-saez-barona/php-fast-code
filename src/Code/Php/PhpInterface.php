<?php

namespace ItiCps\Code\Php;

use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

class PhpInterface extends TextBlock
{
    private string $name;
    private string $superInterface = "";

    public function __construct(string $name, string $superInterface = "")
    {
        parent::__construct();

        $this->name = $name;
        $this->superInterface = $superInterface;

        $this->addTextBlock()->as("methods");
    }

    public function setSuperInterface(string $superInterface): static
    {
        $this->superInterface = $superInterface;
        return $this;
    }

    public function dump(): void
    {
        Buffer::put("interface {$this->name}", false);
        if ($this->superInterface != "") {
            Buffer::put(" extends {$this->superInterface}", false);
        }
        Buffer::emptyline();
        Buffer::put("{");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }
}
