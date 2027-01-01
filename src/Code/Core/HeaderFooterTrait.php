<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Core;


trait HeaderFooterTrait
{
    private ?TextBlock $header = null;
    private ?TextBlock $footer = null;

    /**
     * @return TextBlock
     */
    public function getHeader(): TextBlock
    {
        if (is_null($this->header)) {
            $this->header = new TextBlock();
        }
        return $this->header;
    }

    /**
     * @return TextBlock
     */
    public function getFooter(): TextBlock
    {
        if (is_null($this->footer)) {
            $this->footer = new TextBlock();
        }
        return $this->footer;
    }

    /**
     * Sets a TextBlock to be used as the header
     *
     * @param TextBlock $header
     * @return HeaderFooterTrait
     */
    public function setHeader(TextBlock $header): static
    {
        $this->header = $header;
        return $this;
    }

    /**
     * Sets a TextBlock to be used as the footer
     *
     * @param TextBlock $footer
     * @return HeaderFooterTrait
     */
    public function setFooter(TextBlock $footer): static
    {
        $this->footer = $footer;
        return $this;
    }
}