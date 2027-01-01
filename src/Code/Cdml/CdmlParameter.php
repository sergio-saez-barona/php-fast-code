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

class CdmlParameter extends Text
{
    /**
     * @param string $name
     * @param string $type CDML text
     * @param string $cardinality CDML text (see CdmlValue)
     * @param string $direction in, inout or out
     * @param string $kind `:` (value) or `->` (reference)
     * @param string|null $value CDML text of the default value
     */
    public function __construct(private string $name, private string $type, private string $cardinality = "",
                                private string $direction = "", private string $kind = ":",
                                private ?string $value = null)
    {
    }

    /**
     * The parameter as it is written inside the parameter list of the operation
     */
    public function text(): string
    {
        $text = ($this->direction !== "" ? "{$this->direction} " : "")
            . "{$this->name} {$this->kind} " . CdmlValue::typed($this->type, $this->cardinality);
        if (!is_null($this->value)) {
            $text .= " = {$this->value}";
        }
        return $text;
    }

    public function dump(): void
    {
        Buffer::put($this->text(), false);
    }
}
