<?php

namespace Ssaezba\PhpFastCode\Cdml;

use Ssaezba\PhpFastCode\Facades\Buffer;

class CdmlExtension extends CdmlNamedItem
{
    private string $url;

    /**
     * CdmlExtension constructor.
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