<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 20/10/17
 * Time: 19:03
 */

namespace ItiCps\Support\Code\C;

use ItiCps\Support\Code\FinalNode;
use ItiCps\Support\Code\Node;

class CCommentBlock extends FinalNode
{

    private $lines = [];

    /**
     * CCommentNode constructor.
     * @param $line
     */
    public function __construct($line = null)
    {
        parent::__construct();

        if (!is_null($line)) {
            $this->addLine($line);
        }
    }

    public function addLine($line): Node
    {
        $line = rtrim($line);
        if (strpos($line, "\n")) {
            $this->lines = $this->lines + explode("\n", $line);
        } else {
            $this->lines[] = $line;
        }

        return $this;
    }

    public function addString(string $str): Node
    {
        return $this->addLine($str);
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