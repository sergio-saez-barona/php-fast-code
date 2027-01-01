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

namespace Ssaezba\PhpFastCode\Typescript;

use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

class TSCommentLine extends Text
{
    private string $line;
    private bool $bottomEmptyLine;
    private bool $blockComments;

    /**
     * TSCommentLine constructor.
     * @param string $line
     * @param bool $blockComments
     * @param bool $bottomEmptyLine
     */
    public function __construct(string $line, bool $blockComments = false, bool $bottomEmptyLine = false)
    {
        $this->line = trim($line);
        $this->blockComments = $blockComments;
        $this->bottomEmptyLine = $bottomEmptyLine;
    }

    public function dump(): void
    {
        $prefix = ($this->blockComments) ? "/*" : "//";
        $prefix .= (substr($this->line, 0, 1) == "*") ? "" : " ";

        $suffix = (substr($this->line, -1, 1) == "*") ? "" : " ";
        $suffix .= ($this->blockComments) ? "*/" : "";

        Buffer::put("{$prefix}{$this->line}{$suffix}");
        if ($this->bottomEmptyLine) {
            Buffer::emptyline();
        }
    }

}