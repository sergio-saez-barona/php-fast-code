<?php

namespace ItiCps\Code\Typescript;

use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

class TSCase extends TextBlock
{

    /** @var array $labels */
    private $labels = [];
    /**
     * @var bool
     */
    private $breakRequired;

    /**
     * TSCase constructor.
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
     * @return TSCase
     */
    public function addLabel(string $label): TSCase
    {
        $this->labels[] = $label;

        return $this;
    }

    /**
     * Set if a final breask is required or not (default: true)
     *
     * @param bool $breakRequired
     * @return TSCase
     */
    public function setBreakRequired(bool $breakRequired = true): TSCase
    {
        $this->breakRequired = $breakRequired;

        return $this;
    }

    public function dump()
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