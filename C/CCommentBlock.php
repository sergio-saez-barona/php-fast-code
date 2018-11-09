<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 20/10/17
 * Time: 19:03
 */

namespace ItiCps\Support\Code\C;


class CCommentBlock extends CBlock
{

    private $lines = [];

    /**
     * CCommentBlock constructor.
     * @param $line
     */
    public function __construct($line)
    {
        parent::__construct();

        $this->addLine($line);
    }

    public function addLine($line)
    {
        if (strpos($line, "\n")) {
            $this->lines = $this->lines + explode("\n", $line);
        } else {
            $this->lines[] = rtrip($line);
        }
    }

    public function add($line)
    {
        if (!is_string($line)) {
            throw new \Exception("'Comment' blocks only accept strings");
        }

        $this->addLine($line);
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