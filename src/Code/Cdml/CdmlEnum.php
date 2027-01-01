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
use Ssaezba\PhpFastCode\Facades\Buffer;

/**
 * An enumeration. The commas between literals are written by the enum.
 */
class CdmlEnum extends Block
{
    use CdmlAnnotationsTrait;

    public function __construct(private string $name)
    {
        $this->allow(CdmlEnumLiteral::class);
    }

    public function dump(): void
    {
        $this->dumpElement("enum {$this->name}", " {");
        Buffer::tab();
        $literals = $this->getContents();
        $last = count($literals) - 1;
        foreach ($literals as $index => $literal) {
            $literal->dumpLiteral($index < $last);
        }
        Buffer::untab();
        Buffer::put("}");
    }
}
