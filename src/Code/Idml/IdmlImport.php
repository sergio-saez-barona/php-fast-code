<?php


namespace Ssaezba\PhpFastCode\Idml;


use Ssaezba\PhpFastCode\Facades\Buffer;

class IdmlImport extends IdmlNamedElement
{
    private string $filename;

    /**
     * IdmlImport constructor.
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