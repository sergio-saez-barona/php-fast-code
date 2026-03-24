<?php

namespace ItiCps\Code\Ada;

use ItiCps\Code\Core\Text;
use ItiCps\Code\Facades\Buffer;

class AdaCommentLineSeparator extends Text
{
    private string $label;
    private int $length;

    public function __construct(string $label = "", int $length = 80)
    {
        parent::__construct();

        $this->label = $label;
        $this->length = $length;
    }

    public function dump(): void
    {
        if ($this->label != "") {
            $remaining = $this->length - strlen($this->label) - 5; // "-- " + " " + padding
            $padding = ($remaining > 0) ? str_repeat("-", $remaining) : "";
            Buffer::put("-- {$this->label} {$padding}");
        } else {
            Buffer::put(str_repeat("-", $this->length));
        }
    }
}
