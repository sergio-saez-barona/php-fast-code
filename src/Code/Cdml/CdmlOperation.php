<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Cdml;
use Ssaezba\PhpFastCode\Core\Block;

/**
 * An operation. Its parameters are written inline. In an interface the flags are not written.
 */
class CdmlOperation extends Block
{
    use CdmlAnnotationsTrait;

    private string $visibility = "";
    private bool $final = false;
    private bool $abstract = false;
    private bool $static = false;

    /**
     * @param string $name
     * @param string $returnType CDML text, empty when the operation returns nothing
     * @param string $returnCardinality CDML text (see CdmlValue)
     * @param string $returnKind `:` (value) or `->` (reference)
     */
    public function __construct(private string $name, private string $returnType = "",
                                private string $returnCardinality = "", private string $returnKind = ":")
    {
        $this->allow(CdmlParameter::class);
    }

    public function setVisibility(string $visibility): static
    {
        $this->visibility = $visibility;
        return $this;
    }

    public function setFinal(bool $final = true): static
    {
        $this->final = $final;
        return $this;
    }

    public function setAbstract(bool $abstract = true): static
    {
        $this->abstract = $abstract;
        return $this;
    }

    public function setStatic(bool $static = true): static
    {
        $this->static = $static;
        return $this;
    }

    public function dump(): void
    {
        $parameters = array_map(fn(CdmlParameter $parameter) => $parameter->text(), $this->getContents());
        $text = "{$this->name} (" . implode(", ", $parameters) . ")";
        if ($this->returnType !== "") {
            $text .= " {$this->returnKind} " . CdmlValue::typed($this->returnType, $this->returnCardinality);
        }
        if (!($this->getParent() instanceof CdmlInterface)) {
            $text .= CdmlValue::flags([
                $this->visibility,
                $this->final ? "final" : "",
                $this->abstract ? "abstract" : "",
                $this->static ? "static" : "",
            ]);
        }
        $this->dumpElement($text, ";");
    }
}
