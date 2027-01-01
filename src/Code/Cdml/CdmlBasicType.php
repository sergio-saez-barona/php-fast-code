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
 * A basic type, written with the keyword `type`
 */
class CdmlBasicType extends Block
{
    use CdmlAnnotationsTrait;

    public function __construct(private string $name)
    {
        $this->allow(CdmlCommentLine::class, CdmlCommentBlock::class, NewLine::class, CdmlRepresentation::class);
    }

    public function dump(): void
    {
        $this->dumpElement("type {$this->name}", " {");
        Buffer::tab();
        parent::dump();
        Buffer::untab();
        Buffer::put("}");
    }
}
