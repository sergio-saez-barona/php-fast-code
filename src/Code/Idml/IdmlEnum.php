<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Idml;


use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Idml\Traits\IdmlFlagsTrait;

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