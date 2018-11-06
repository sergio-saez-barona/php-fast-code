<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 20/10/17
 * Time: 19:37
 */

namespace ItiCps\Support\Code\C;


class CCommentLineSeparator extends CBlock
{
    private $line;

    /**
     * CCommentLineSeparator constructor.
     * @param $line
     */
    public function __construct($line)
    {
        parent::__construct();

        $this->line = trim($line);
    }

    public function dump()
    {
        $this->put("// *** {$this->line} ***");
    }

    public function add($block)
    {
        throw new \Exception("Comment line separators do not accept any nested element");
    }
}