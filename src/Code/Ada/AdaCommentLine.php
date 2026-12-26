<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Ada;

use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

class AdaCommentLine extends Text
{
    private string $line;
    private bool $bottomEmptyLine;

    public function __construct(string $line, bool $bottomEmptyLine = false)
    {
        $this->line = trim($line);
        $this->bottomEmptyLine = $bottomEmptyLine;
    }

    public function dump(): void
    {
        Buffer::put("--  {$this->line}");
        if ($this->bottomEmptyLine) {
            Buffer::emptyline();
        }
    }
}
