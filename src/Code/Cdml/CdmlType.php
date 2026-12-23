<?php


namespace Ssaezba\PhpFastCode\Cdml;


use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Core\TextBlock;

class CdmlType extends CdmlModelElement
{
    /**
     * CdmlType constructor.
     * @param string $name
     */
    public function __construct(string $name)
    {
        parent::__construct($name);

        $this->allow(CdmlTypeLangSpec::class);
    }

    public function dump(): void
    {
        Buffer::put("type {$this->name}");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::emptyline();
    }


}