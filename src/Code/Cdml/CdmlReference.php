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

class CdmlReference extends Text
{
    use CdmlAnnotationsTrait;
    use CdmlFlagsTrait;

    private string $target = "";
    private string $refines = "";
    private string $resolution = "";
    private ?string $value = null;

    /**
     * @param string $name
     * @param string $type CDML text
     * @param string $cardinality CDML text (see CdmlValue)
     * @param string $relation `->`, `=>` or `->>`
     */
    public function __construct(private string $name, private string $type, private string $cardinality = "",
                                private string $relation = "->")
    {
    }

    /**
     * The reference of the other class that is the opposite end: `name -> target : Type`
     */
    public function setTarget(string $target): static
    {
        $this->target = $target;
        return $this;
    }

    public function setRefines(string $refines): static
    {
        $this->refines = $refines;
        return $this;
    }

    /**
     * @param string $resolution plain string after `is` (lazy, volatile...)
     */
    public function setResolution(string $resolution): static
    {
        $this->resolution = $resolution;
        return $this;
    }

    /**
     * @param string|null $value CDML text of the inline value, written after `<-`
     */
    public function setValue(?string $value): static
    {
        $this->value = $value;
        return $this;
    }

    public function dump(): void
    {
        $text = "{$this->name} {$this->relation} ";
        if ($this->target !== "") {
            $text .= "{$this->target} : ";
        }
        $text .= CdmlValue::typed($this->type, $this->cardinality);
        if (!is_null($this->value)) {
            $text .= " <- {$this->value}";
        }
        if ($this->refines !== "") {
            $text .= " refines {$this->refines}";
        }
        $text .= CdmlValue::flags([...$this->structuralFlags(), $this->resolution]);
        $this->dumpElement($text, ";");
    }
}
