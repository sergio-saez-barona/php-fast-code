<?php


namespace Ssaezba\PhpFastCode\Idml;


use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Core\TextBlock;

class IdmlType extends IdmlModelElement
{
    /**
     * IdmlType constructor.
     * @param string $name
     */
    public function __construct(string $name)
    {
        parent::__construct($name);

        $this->allow(IdmlTypeLangSpec::class);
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