<?php

namespace ItiCps\Code\Ada;

use ItiCps\Code\Core\Text;
use ItiCps\Code\Facades\Buffer;

class AdaCommentLine extends Text
{
    private string $line;
    private bool $bottomEmptyLine;

    public function __construct(string $line, bool $bottomEmptyLine = false)
    {
        parent::__construct();

        $this->line = trim($line);
        $this->bottomEmptyLine = $bottomEmptyLine;
    }

    public function dump(): void
    {
        Buffer::put("-- {$this->line}");
        if ($this->bottomEmptyLine) {
            Buffer::emptyline();
        }
    }
}
