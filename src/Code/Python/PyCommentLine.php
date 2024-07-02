<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 20/10/17
 * Time: 19:37
 */

namespace ItiCps\Code\Python;

use ItiCps\Code\Core\Text;
use ItiCps\Code\Facades\Buffer;

class PyCommentLine extends Text
{
    private string $line;
    /**
     * @var bool
     */
    private $bottomEmptyLine;

    /**
     * PyCommentLine constructor.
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