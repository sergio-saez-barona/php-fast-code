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
 * Time: 19:03
 */

namespace Ssaezba\PhpFastCode\Python;

use Ssaezba\PhpFastCode\Core\Node;
use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

class PyCommentBlock extends Text
{
    private array $lines = [];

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
     */
    public function addLine(string $line = ""): void
    {
        $line = rtrim($line);
        if (strpos($line, "\n")) {
            $this->lines = $this->lines + explode("\n", $line);
        } else {
            $this->lines[] = $line;
        }
    }

    /**
     * Adds a new text line to the comment block
     * @param string $str
     */
    public function addString(string $str): void
    {
        $this->addLine($str);
    }

    public function dump(): void
    {
        foreach ($this->lines as $line) {
            $line = rtrim($line);
            Buffer::put("# {$line}");
        }
    }
}