<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 20/10/17
 * Time: 19:37
 */

namespace Ssaezba\PhpFastCode\Python;

use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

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