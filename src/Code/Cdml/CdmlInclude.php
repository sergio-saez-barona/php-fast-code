<?php

namespace Ssaezba\PhpFastCode\Cdml;

use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\AppSupport\Support\Facades\Log;

class CdmlInclude extends Text
{
    private string $filename;
    private array $languages = [];

    /**
     * CdmlImport constructor.
     * @param string $filename
     */
    public function __construct(string $filename)
    {
        $this->filename = $filename;
    }

    public function addLang(string $lang): void
    {
        if (isset($this->languages[$lang])) {
            Log::critical("Lang '$lang' already allowed for '{$this->filename}'");
        }
        $this->languages[$lang] = $lang;
    }

    public function dump(): void
    {
        Buffer::put("include \"{$this->filename}\"", false);
        if (!empty($this->languages)) {
            Buffer::put(' when "' . implode('", "', $this->languages) . '"', false);
        }
        Buffer::emptyline();
    }
}