<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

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
