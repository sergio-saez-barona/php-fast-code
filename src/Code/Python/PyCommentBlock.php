<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 20/10/17
 * Time: 19:03
 */

namespace ItiCps\Code\Python;

use ItiCps\Code\Core\Node;
use ItiCps\Code\Core\Text;
use ItiCps\Code\Facades\Buffer;

class PyCommentBlock extends Text
{
    private $lines = [];

    /**
     * PyCommentBlock constructor.
     *
     * @param string|null $line
     */
    public function __construct(string $line = "")
    {
        if ($line) {
            $this->addLine($line);
        }
    }

    /**
     * Adds a new text line to the comment block
     * @param string $line
     * @return $this
     */
    public function addLine(string $line = "")
    {
        $line = rtrim($line);
        if (strpos($line, "\n")) {
            $this->lines = $this->lines + explode("\n", $line);
        } else {
            $this->lines[] = $line;
        }

        return $this;
    }

    /**
     * Adds a new text line to the comment block
     * @param string $str
     * @return Node
     */
    public function addString(string $str): Node
    {
        return $this->addLine($str);
    }

    public function dump()
    {
        foreach ($this->lines as $line) {
            $line = rtrim($line);
            Buffer::put("# {$line}");
        }
    }
}