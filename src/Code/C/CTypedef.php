<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\C;

use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

class CTypedef extends Text
{
    private string $type;
    private string $alias;

    public function __construct(string $type, string $alias)
    {
        $this->type = $type;
        $this->alias = $alias;
    }

    public function dump(): void
    {
        Buffer::put("typedef {$this->type} {$this->alias};");
    }
}
