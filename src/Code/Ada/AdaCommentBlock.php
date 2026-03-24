<?php

namespace ItiCps\Code\Ada;

use ItiCps\Code\Core\Node;
use ItiCps\Code\Core\Text;
use ItiCps\Code\Facades\Buffer;

class AdaCommentBlock extends Text
{
    private array $lines = [];

    public function __construct(string $line = "")
    {
        parent::__construct();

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
            Buffer::put("-- {$line}");
        }
    }
}
