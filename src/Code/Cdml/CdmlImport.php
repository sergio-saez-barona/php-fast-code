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

class CdmlImport extends Text
{
    public function __construct(private string $filename, private string $alias)
    {
    }

    public function dump(): void
    {
        Buffer::put("import " . CdmlValue::string($this->filename) . " as {$this->alias};");
    }
}
