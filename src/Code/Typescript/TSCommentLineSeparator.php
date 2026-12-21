<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 20/10/17
 * Time: 19:37
 */

namespace Ssaezba\PhpFastCode\Typescript;


class TSCommentLineSeparator extends TSCommentLine
{
    /**
     * TSCommentLineSeparator constructor.
     * @param string $line
     * @param int $width
     */
    public function __construct(string $line, int $width = 0)
    {
        $str = "*** {$line} ";
        if ($width == 0) {
            $str .= "***";
        } else {
            $str .= str_repeat("*", $width - strlen($str));
        }

        parent::__construct($str, true, true);
    }
}