<?php

namespace ItiCps\Code\Idml;

use ItiCps\Code\Core\NewLine;
use ItiCps\Code\Facades\Buffer;

class IdmlPackage extends IdmlNamedElement
{
    /**
     * IdmlPackage constructor.
     */
    public function __construct(string $name)
    {
        parent::__construct($name);

        $this->allow(IdmlCommentBlock::class, NewLine::class,
            IdmlInclude::class, IdmlType::class, IdmlEnum::class,
            IdmlDatatype::class, IdmlClass::class, IdmlObject::class);
    }

    public function dump(): void
    {
        Buffer::emptyline();
        Buffer::put("package " . $this->getName());
        Buffer::emptyline();
        Buffer::tab();

        parent::dump();

        Buffer::untab();
    }
}