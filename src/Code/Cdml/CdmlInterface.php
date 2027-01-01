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

/**
 * An interface. Its operations are written without flags.
 */
class CdmlInterface extends Block
{
    use CdmlAnnotationsTrait;

    private bool $virtual = false;

    public function __construct(private string $name, private string $superInterface = "")
    {
        $this->allow(CdmlCommentLine::class, CdmlCommentBlock::class, NewLine::class, CdmlOperation::class);
    }

    public function setVirtual(bool $virtual = true): static
    {
        $this->virtual = $virtual;
        return $this;
    }

    public function dump(): void
    {
        $head = "interface {$this->name}";
        if ($this->superInterface !== "") {
            $head .= " extends {$this->superInterface}";
        }
        $head .= CdmlValue::flags([$this->virtual ? "virtual" : ""]);
        $this->dumpElement($head, " {");
        Buffer::tab();
        parent::dump();
        Buffer::untab();
        Buffer::put("}");
    }
}
