<?php


namespace Ssaezba\PhpFastCode\Cdml;


use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Cdml\Traits\CdmlFlagsTrait;

class CdmlEnum extends CdmlModelElement
{
    use CdmlFlagsTrait;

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