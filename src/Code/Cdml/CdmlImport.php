<?php


namespace Ssaezba\PhpFastCode\Cdml;


use Ssaezba\PhpFastCode\Facades\Buffer;

class CdmlImport extends CdmlNamedElement
{
    private string $filename;

    /**
     * CdmlImport constructor.
     * @param string $name
     * @param string $filename
     */
    public function __construct(string $name, string $filename)
    {
        parent::__construct($name);

        $this->filename = $filename;
    }

    public function dump(): void
    {
        Buffer::put("import \"{$this->filename}\" as {$this->name}");
    }
}