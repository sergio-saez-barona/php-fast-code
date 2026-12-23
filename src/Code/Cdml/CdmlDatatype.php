<?php


namespace Ssaezba\PhpFastCode\Cdml;

use Ssaezba\PhpFastCode\Core\NewLine;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Cdml\Traits\CdmlFlagsTrait;

class CdmlDatatype extends CdmlModelElement
{
    use CdmlFlagsTrait;

    public function __construct(string $name)
    {
        parent::__construct($name);

        $this->allow(CdmlAttributeMember::class, CdmlOperationMember::class, NewLine::class);
    }

    public function dump(): void
    {
        Buffer::put("datatype {$this->name}", false);
        $this->dumpFlags();
        $this->dumpExtensions();

        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::emptyline();
    }

}