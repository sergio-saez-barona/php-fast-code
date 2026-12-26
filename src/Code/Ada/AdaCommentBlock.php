<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Ada;

use Ssaezba\PhpFastCode\Core\Node;
use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

class AdaCommentBlock extends Text
{
    private array $lines = [];

    public function __construct(string $line = "")
    {
        if ($line) {
            $this->addLine($line);
        }
    }

    public function addLine(string $line = ""): self
    {
        $line = rtrim($line);
        if (strpos($line, "\n")) {
            $this->lines = array_merge($this->lines, explode("\n", $line));
        } else {
            $this->lines[] = $line;
        }

        return $this;
    }

    public function addString(string $str): Node
    {
        return $this->addLine($str);
    }

    public function dump(): void
    {
        foreach ($this->lines as $line) {
            $line = rtrim($line);
            Buffer::put("--  {$line}");
        }
    }
}
