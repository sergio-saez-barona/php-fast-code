<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 20/10/17
 * Time: 19:03
 */

namespace Ssaezba\PhpFastCode\C;

use Ssaezba\PhpFastCode\Core\Node;
use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

class CCommentBlock extends Text
{
    private bool $docFormat;
    private array $lines = [];

    /**
     * CCommentBlock constructor.
     *
     * @param string $line
     * @param bool $docFormat
     */
    public function __construct(string $line = "", bool $docFormat = false)
    {
        $this->docFormat = $docFormat;

        if ($line) {
            $this->addLine($line);
        }
    }

    /**
     * Adds a new text line to the comment block
     * @param string $line
     * @return $this
     */
    public function addLine(string $line = ""): static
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

    public function dump(): void
    {
        Buffer::put("/*" . (($this->docFormat) ? "*" : ""));
        foreach ($this->lines as $line) {
            $line = rtrim($line);
            Buffer::put(" * {$line}");
        }
        Buffer::put(" */");
    }

}