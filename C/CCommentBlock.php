<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 20/10/17
 * Time: 19:03
 */

namespace ItiCps\Support\Code\C;

use ItiCps\Support\Code\FinalNode;

class CCommentBlock extends FinalNode
{

    private $lines = [];

    /**
     * CCommentNode constructor.
     * @param $line
     */
    public function __construct($line)
    {
        parent::__construct();

        $this->addLine($line);
    }

    public function addLine($line)
    {
        $line = rtrim($line);
        if (strpos($line, "\n")) {
            $this->lines = $this->lines + explode("\n", $line);
        } else {
            $this->lines[] = $line;
        }
    }

    public function addString($str)
    {
        $this->addLine($str);
    }

    public function dump()
    {
        $this->put("/*");
        foreach ($this->lines as $line) {
            $line = rtrim($line);
            $this->put(" * {$line}");
        }
        $this->put(" */");
    }

}