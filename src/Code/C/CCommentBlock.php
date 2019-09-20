<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 20/10/17
 * Time: 19:03
 */

namespace ItiCps\Code\C;

use ItiCps\Code\FinalNode;
use ItiCps\Code\Node;

class CCommentBlock extends FinalNode
{

    private $docFormat = false;
    private $lines = [];

    /**
     * CCommentNode constructor.
     * @param string|null $line
     * @param bool $docFormat
     */
    public function __construct(string $line = null, bool $docFormat = false)
    {
        parent::__construct();

        $this->docFormat = $docFormat;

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
        $this->put("/*" . ($this->docFormat) ? "*" : "");
        foreach ($this->lines as $line) {
            $line = rtrim($line);
            $this->put(" * {$line}");
        }
        $this->put(" */");
    }

}