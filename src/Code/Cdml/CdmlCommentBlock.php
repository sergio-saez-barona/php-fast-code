<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Cdml;
use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

class CdmlCommentBlock extends Text
{
    private bool $docFormat;
    private array $lines = [];

    public function __construct(string $line = "", bool $docFormat = false)
    {
        $this->docFormat = $docFormat;
        if ($line !== "") {
            $this->addLine($line);
        }
    }

    /**
     * Adds a line (or several, separated by new lines) to the comment
     */
    public function addLine(string $line = ""): static
    {
        foreach (explode("\n", rtrim($line)) as $part) {
            $this->lines[] = rtrim($part);
        }
        return $this;
    }

    public function addString(string $str): static
    {
        return $this->addLine($str);
    }

    public function dump(): void
    {
        Buffer::put("/*" . ($this->docFormat ? "*" : ""));
        foreach ($this->lines as $line) {
            Buffer::put(rtrim(" * {$line}"));
        }
        Buffer::put(" */");
    }
}
