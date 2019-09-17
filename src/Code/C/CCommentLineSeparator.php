<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 20/10/17
 * Time: 19:37
 */

namespace ItiCps\Support\Code\C;


class CCommentLineSeparator extends CCommentLine
{
    /**
     * CCommentLineSeparator constructor.
     * @param $line
     */
    public function __construct($line)
    {
        parent::__construct("*** {$line} ***");
    }
}