<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Cdml;
use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

class CdmlCommentLine extends Text
{
    private string $line;

    public function __construct(string $line)
    {
        $this->line = trim($line);
    }

    public function dump(): void
    {
        Buffer::put(rtrim("// {$this->line}"));
    }
}
