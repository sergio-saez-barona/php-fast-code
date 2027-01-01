<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Ada;

use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

class AdaSentence extends Text
{
    private string $sentence;
    private string $comment;

    public function __construct(string $sentence, string $comment = "")
    {
        $this->sentence = $sentence;
        $this->comment = $comment;
    }

    public function setSentence(string $sentence): self
    {
        $this->sentence = $sentence;
        return $this;
    }

    public function setComment(string $comment): self
    {
        $this->comment = $comment;
        return $this;
    }

    public function dump(): void
    {
        $commentStr = ($this->comment != "") ? " -- {$this->comment}" : "";
        Buffer::put("{$this->sentence};{$commentStr}");
    }
}
