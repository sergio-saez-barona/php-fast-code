<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Ada;

use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

/**
 * Ada box comment:
 *   ----------------------
 *   -- My Section Title --
 *   ----------------------
 */
class AdaCommentBox extends Text
{
    private array $lines = [];
    private int $width;

    /**
     * @param string $line Initial line (optional)
     * @param int $width Total width of the box (including "-- " prefix)
     */
    public function __construct(string $line = "", int $width = 40)
    {
        $this->width = $width;

        if ($line) {
            $this->addLine($line);
        }
    }

    public function addLine(string $line): self
    {
        $this->lines[] = $line;
        return $this;
    }

    public function dump(): void
    {
        // Calculate inner width: total - "--  " prefix (4) - "  --" suffix (4)
        $innerWidth = $this->width - 8;
        if ($innerWidth < 1) {
            $innerWidth = 1;
        }

        // Adjust width to the longest line if needed
        foreach ($this->lines as $line) {
            if (strlen($line) > $innerWidth) {
                $innerWidth = strlen($line);
            }
        }

        $border = str_repeat("-", $innerWidth + 8);

        Buffer::put($border);
        foreach ($this->lines as $line) {
            $padded = str_pad($line, $innerWidth);
            Buffer::put("--  {$padded}  --");
        }
        Buffer::put($border);
    }
}
