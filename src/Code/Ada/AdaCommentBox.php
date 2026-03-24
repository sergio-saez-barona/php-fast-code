<?php

namespace ItiCps\Code\Ada;

use ItiCps\Code\Core\Text;
use ItiCps\Code\Facades\Buffer;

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
        parent::__construct();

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
        // Calculate inner width: total - "-- " prefix (3) - " --" suffix (3)
        $innerWidth = $this->width - 6;
        if ($innerWidth < 1) {
            $innerWidth = 1;
        }

        // Adjust width to the longest line if needed
        foreach ($this->lines as $line) {
            if (strlen($line) > $innerWidth) {
                $innerWidth = strlen($line);
            }
        }

        $border = str_repeat("-", $innerWidth + 6);

        Buffer::put($border);
        foreach ($this->lines as $line) {
            $padded = str_pad($line, $innerWidth);
            Buffer::put("-- {$padded} --");
        }
        Buffer::put($border);
    }
}
