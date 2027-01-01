<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Cpp;

use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

class CppMember extends Text
{
    private string $name;
    private string $type;
    private ?string $value;

    public function __construct(string $name, string $type = "", ?string $value = null)
    {
        $this->name = $name;
        $this->type = $type;
        $this->value = $value;
    }

    public function setType(string $type): static
    {
        $this->type = $type;
        return $this;
    }

    public function setValue(?string $value): static
    {
        $this->value = $value;
        return $this;
    }

    public function dump(): void
    {
        // Type
        if (!empty($this->type)) {
            Buffer::put("{$this->type} ", false);
        }

        // Member name
        Buffer::put("{$this->name}", false);

        // Default value with brace initialization
        if (!is_null($this->value)) {
            Buffer::put(" { {$this->value} }", false);
        }

        Buffer::put(";");
    }
}
