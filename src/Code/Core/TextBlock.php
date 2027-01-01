<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Core;

use Ssaezba\PhpFastCode\Facades\CodeFactory;

class TextBlock extends Block
{
    use HeaderFooterTrait;

    private bool $conditionalHeader = false;
    private bool $conditionalFooter = false;

    /**
     * TextBlock constructor.
     */
    public function __construct()
    {
        $this->allow(TextBlock::class, Text::class);
    }

    /**
     * If true, the header is shown iff the TextBlock has contents
     *
     * @param bool $conditionalHeader
     */
    public function setConditionalHeader(bool $conditionalHeader): void
    {
        $this->conditionalHeader = $conditionalHeader;
    }

    /**
     * If true, the footer is shown iff the TextBlock has contents
     *
     * @param bool $conditionalFooter
     */
    public function setConditionalFooter(bool $conditionalFooter): void
    {
        $this->conditionalFooter = $conditionalFooter;
    }

    public function dump(): void
    {
        if (!$this->conditionalHeader || $this->hasContents()) {
            $this->dumpNode($this->header);
        }

        parent::dump();

        if (!$this->conditionalFooter || $this->hasContents()) {
            $this->dumpNode($this->footer);
        }
    }


}