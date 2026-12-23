<?php


namespace Ssaezba\PhpFastCode\Cdml;

use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

class CdmlCommentLine extends Text
{
    private string $line;
    private bool $bottomEmptyLine;

    /**
     * CCommentLine constructor.
     * @param string $line
     * @param bool $bottomEmptyLine
     */
    public function __construct(string $line, bool $bottomEmptyLine = false)
    {
        $this->line = trim($line);
        $this->bottomEmptyLine = $bottomEmptyLine;
    }

    public function dump(): void
    {
        Buffer::put("# {$this->line}");
        if ($this->bottomEmptyLine) {
            Buffer::emptyline();
        }
    }

}