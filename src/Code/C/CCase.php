<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\C;

use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;

class CCase extends TextBlock
{
    private array $labels = [];
    private bool $breakRequired;

    /**
     * CCase constructor.
     * @param string $label
     * @param bool $breakRequired
     */
    public function __construct(string $label, bool $breakRequired = true)
    {
        parent::__construct();

        $this->addLabel($label);
        $this->breakRequired = $breakRequired;
    }

    /**
     * Adds an extra label to this case
     *
     * @param string $label
     * @return CCase
     */
    public function addLabel(string $label): CCase
    {
        $this->labels[] = $label;

        return $this;
    }

    /**
     * Set if a final breask is required or not (default: true)
     *
     * @param bool $breakRequired
     * @return CCase
     */
    public function setBreakRequired(bool $breakRequired = true): CCase
    {
        $this->breakRequired = $breakRequired;

        return $this;
    }

    public function dump(): void
    {
        Buffer::untab();
        foreach ($this->labels as $label) {
            Buffer::put("case {$label}:");
        }
        Buffer::tab();

        parent::dump();

        if ($this->breakRequired) {
            Buffer::put("break;");
        }
    }

}