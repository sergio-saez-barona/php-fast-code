<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Cdml;
use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

class CdmlEnumLiteral extends Text
{
    use CdmlDocTrait;

    /**
     * @param string $name written quoted when it is not an identifier
     * @param string $label
     * @param int|null $index
     */
    public function __construct(private string $name, private string $label = "", private ?int $index = null)
    {
    }

    public function dumpLiteral(bool $comma): void
    {
        $this->dumpDoc();
        $text = CdmlValue::name($this->name);
        if ($this->label !== "") {
            $text .= " as " . CdmlValue::string($this->label);
        }
        if (!is_null($this->index)) {
            $text .= " = {$this->index}";
        }
        Buffer::put($text . ($comma ? "," : ""));
    }

    public function dump(): void
    {
        $this->dumpLiteral(false);
    }
}
