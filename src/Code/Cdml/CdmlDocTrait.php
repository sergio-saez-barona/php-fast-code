<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Cdml;
use Ssaezba\PhpFastCode\Facades\Buffer;

/**
 * Documentation comment written before an element
 */
trait CdmlDocTrait
{
    private string $doc = "";

    /**
     * Sets the documentation comment of the element: `/** text *\/`
     */
    public function setDoc(string $doc): static
    {
        $this->doc = trim($doc);
        return $this;
    }

    protected function dumpDoc(): void
    {
        if ($this->doc === "") {
            return;
        }
        $lines = explode("\n", str_replace("\r", "", $this->doc));
        if (count($lines) == 1) {
            Buffer::put("/** {$lines[0]} */");
            return;
        }
        Buffer::put("/**");
        foreach ($lines as $line) {
            Buffer::put(rtrim(" * {$line}"));
        }
        Buffer::put(" */");
    }
}
