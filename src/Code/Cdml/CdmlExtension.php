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

class CdmlExtension extends Text
{
    public function __construct(private string $uri, private string $alias)
    {
    }

    public function dump(): void
    {
        Buffer::put("extension " . CdmlValue::string($this->uri) . " as {$this->alias};");
    }
}
