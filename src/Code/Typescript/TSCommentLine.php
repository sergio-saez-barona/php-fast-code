<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 20/10/17
 * Time: 19:37
 */

namespace ItiCps\Code\Typescript;

use ItiCps\Code\Core\Text;
use ItiCps\Code\Facades\Buffer;

class TSCommentLine extends Text
{
    private $line;
    /**
     * @var bool
     */
    private $bottomEmptyLine;
    /**
     * @var bool
     */
    private $blockComments;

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

    public function dump()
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