<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Idml;

use Ssaezba\PhpFastCode\Facades\Buffer;

class IdmlExtension extends IdmlNamedItem
{
    private string $url;

    /**
     * IdmlExtension constructor.
     * @param string $name
     * @param string $url
     */
    public function __construct(string $name, string $url)
    {
        parent::__construct($name);
        
        $this->url = $url;
    }

    public function dump(): void
    {
        Buffer::put("extension \"{$this->url}\" as {$this->name}");
    }
}