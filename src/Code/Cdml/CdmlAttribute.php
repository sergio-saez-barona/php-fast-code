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

class CdmlAttribute extends Text
{
    use CdmlAnnotationsTrait;
    use CdmlFlagsTrait;

    private string $alias = "";

    /**
     * @param string $name
     * @param string $type CDML text
     * @param string $cardinality CDML text (see CdmlValue)
     * @param string|null $value CDML text of the inline value (see CdmlValue)
     */
    public function __construct(private string $name, private string $type, private string $cardinality = "",
                                private ?string $value = null)
    {
    }

    public function setAlias(string $member, string $field): static
    {
        $this->alias = "{$member}.{$field}";
        return $this;
    }

    public function dump(): void
    {
        $text = "{$this->name} : " . CdmlValue::typed($this->type, $this->cardinality);
        if (!is_null($this->value)) {
            $text .= " = {$this->value}";
        }
        if ($this->alias !== "") {
            $text .= " alias {$this->alias}";
        }
        $text .= CdmlValue::flags($this->structuralFlags());
        $this->dumpElement($text, ";");
    }
}
