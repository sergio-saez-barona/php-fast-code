<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Ada;

use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;

/**
 * A single "when" alternative inside a case statement:
 *   when Choice =>
 *      statements;
 */
class AdaCase extends TextBlock
{
    private array $choices = [];

    public function __construct(string $choice)
    {
        parent::__construct();

        $this->addChoice($choice);
    }

    public function addChoice(string $choice): self
    {
        $this->choices[] = $choice;
        return $this;
    }

    public function dump(): void
    {
        Buffer::untab();
        Buffer::put("when " . implode(" | ", $this->choices) . " =>");
        Buffer::tab();

        parent::dump();
    }
}
