<?php

namespace ItiCps\Code\Idml;

use ItiCps\Code\Core\NewLine;
use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\Facades\CodeFactory;

class IdmlPackage extends IdmlNamedElement
{
    private ?IdmlCommentBlock $commentBlock = null;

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

    public function addComment(string $comment)
    {
        if (is_null($this->commentBlock)) {
            $this->commentBlock = CodeFactory::createCommentBlock();
        }

        $this->commentBlock->addLine($comment);
    }

    public function dump(): void
    {
        Buffer::emptyline();
        if ($this->commentBlock) {
            $this->commentBlock->dump();
        }
        Buffer::put("package " . $this->getName());
        Buffer::emptyline();
        Buffer::tab();

        parent::dump();

        Buffer::untab();
    }
}