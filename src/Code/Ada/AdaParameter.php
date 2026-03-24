<?php

namespace ItiCps\Code\Ada;

use ItiCps\Code\Core\Expression;

class AdaParameter extends Expression
{
    private string $name;
    private string $type;
    private string $mode; // "in", "out", "in out", or ""

    public function __construct(string $name, string $type = "", string $mode = "")
    {
        $this->name = $name;
        $this->type = $type;
        $this->mode = $mode;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }

    public function getMode(): string
    {
        return $this->mode;
    }

    public function setMode(string $mode): self
    {
        $this->mode = $mode;
        return $this;
    }

    public function toString()
    {
        $modeStr = ($this->mode != "") ? "{$this->mode} " : "";

        if ($this->name) {
            return "{$this->name} : {$modeStr}{$this->type}";
        }

        return $this->type;
    }
}
