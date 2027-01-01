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

class CdmlReferenceInit extends Text
{
    use CdmlDocTrait;

    /**
     * @param string $name
     * @param string $value CDML text (see CdmlValue)
     */
    public function __construct(private string $name, private string $value)
    {
    }

    public function dump(): void
    {
        $this->dumpDoc();
        Buffer::put("{$this->name} <- {$this->value};");
    }
}
