<?php
/*
 * php-fast-code
 * @file: HeaderFooterTrait.php
 * @author: ssaez
 */

namespace ItiCps\Code\Core;


trait HeaderFooterTrait
{
    /** @var TextBlock $header */
    private $header = null;

    /** @var TextBlock $footer */
    private $footer = null;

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
     * @param string $type
     * @return HeaderFooterTrait
     */
    public function setHeader(TextBlock $header)
    {
        $this->header = $header;
        return $this;
    }

    /**
     * Sets a TextBlock to be used as the footer
     *
     * @param string $type
     * @return HeaderFooterTrait
     */
    public function setFooter(TextBlock $footer)
    {
        $this->footer = $footer;
        return $this;
    }
}