<?php


namespace ItiCps\Code\Idml;

use ItiCps\Code\Core\NewLine;
use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\Idml\Traits\IdmlFlagsTrait;

class IdmlDatatype extends IdmlModelElement
{
    use IdmlFlagsTrait;

    public function __construct(string $name)
    {
        parent::__construct($name);

        $this->allow(IdmlAttributeMember::class, IdmlOperationMember::class, NewLine::class);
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