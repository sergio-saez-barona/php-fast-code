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
use Ssaezba\PhpFastCode\Core\NewLine;
use Ssaezba\PhpFastCode\Facades\Buffer;

class CdmlClass extends Block
{
    use CdmlAnnotationsTrait;

    private array $interfaces = [];
    private bool $abstract = false;
    private bool $final = false;
    private bool $singleton = false;
    private bool $transient = false;

    public function __construct(private string $name, private string $superclass = "")
    {
        $this->allow(CdmlCommentLine::class, CdmlCommentBlock::class, NewLine::class,
            CdmlAttribute::class, CdmlReference::class, CdmlOperation::class,
            CdmlAttributeInit::class, CdmlReferenceInit::class);
    }

    public function addInterface(string $type): static
    {
        $this->interfaces[] = $type;
        return $this;
    }

    public function setAbstract(bool $abstract = true): static
    {
        $this->abstract = $abstract;
        return $this;
    }

    public function setFinal(bool $final = true): static
    {
        $this->final = $final;
        return $this;
    }

    public function setSingleton(bool $singleton = true): static
    {
        $this->singleton = $singleton;
        return $this;
    }

    public function setTransient(bool $transient = true): static
    {
        $this->transient = $transient;
        return $this;
    }

    public function dump(): void
    {
        $head = "class {$this->name}";
        if ($this->superclass !== "") {
            $head .= " extends {$this->superclass}";
        }
        if (!empty($this->interfaces)) {
            $head .= " implements " . implode(", ", $this->interfaces);
        }
        $head .= CdmlValue::flags([
            $this->transient ? "transient" : "",
            $this->final ? "final" : "",
            $this->abstract ? "abstract" : "",
            $this->singleton ? "singleton" : "",
        ]);
        if (!$this->hasContents()) {
            $this->dumpElement($head, ";");
            return;
        }
        $this->dumpElement($head, " {");
        Buffer::tab();
        parent::dump();
        Buffer::untab();
        Buffer::put("}");
    }
}
