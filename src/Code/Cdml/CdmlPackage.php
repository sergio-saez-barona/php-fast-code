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

class CdmlPackage extends Block
{
    use CdmlDocTrait;

    private bool $transient;

    /**
     * @param string $name may be dotted (A.B.C), it is written as is
     */
    public function __construct(private string $name, bool $transient = false)
    {
        $this->transient = $transient;
        $this->allow(CdmlCommentLine::class, CdmlCommentBlock::class, NewLine::class,
            CdmlClass::class, CdmlInterface::class, CdmlRecord::class, CdmlBasicType::class, CdmlEnum::class);
    }

    public function setTransient(bool $transient = true): static
    {
        $this->transient = $transient;
        return $this;
    }

    public function dump(): void
    {
        $this->dumpDoc();
        Buffer::put("package {$this->name}" . CdmlValue::flags([$this->transient ? "transient" : ""]) . " {");
        Buffer::tab();
        parent::dump();
        Buffer::untab();
        Buffer::put("}");
    }
}
