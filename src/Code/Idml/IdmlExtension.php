<?php

namespace ItiCps\Code\Idml;

use ItiCps\Code\Facades\Buffer;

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