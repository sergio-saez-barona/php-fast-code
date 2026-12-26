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

class AdaCommentLineSeparator extends Text
{
    private string $label;
    private int $length;

    public function __construct(string $label = "", int $length = 80)
    {
        $this->label = $label;
        $this->length = $length;
    }

    public function dump(): void
    {
        if ($this->label != "") {
            $remaining = $this->length - strlen($this->label) - 6; // "-- " + " " + padding
            $padding = ($remaining > 0) ? str_repeat("-", $remaining) : "";
            Buffer::put("--  {$this->label} {$padding}");
        } else {
            Buffer::put(str_repeat("-", $this->length));
        }
    }
}
