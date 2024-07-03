<?php


namespace ItiCps\Code\Idml;


use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\Idml\Traits\IdmlFlagsTrait;

class IdmlEnum extends IdmlModelElement
{
    use IdmlFlagsTrait;

    private array $values = [];

    public function __construct(string $name)
    {
        parent::__construct($name);
    }

    public function addToValues(string $name, string $label = ""): void
    {
        $label = $label ?: $name;

        $this->values[$name] = $label;
    }

    public function dump(): void
    {
        Buffer::put("enum {$this->name}", false);
        $this->dumpFlags();

        Buffer::tab();
        foreach ($this->values as $name => $label) {
            if (!str_contains($name, " ")) {
                Buffer::put("{$name} as \"{$label}\"");
            } else {
                Buffer::put("\"{$name}\" as \"{$label}\"");
            }
        }
        Buffer::untab();
        Buffer::emptyline();
    }

}