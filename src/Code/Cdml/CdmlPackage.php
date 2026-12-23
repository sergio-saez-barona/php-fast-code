<?php

namespace Ssaezba\PhpFastCode\Cdml;

use Ssaezba\PhpFastCode\Core\NewLine;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Facades\CodeFactory;

class CdmlPackage extends CdmlNamedElement
{
    private ?CdmlCommentBlock $commentBlock = null;

    /**
     * CdmlPackage constructor.
     */
    public function __construct(string $name)
    {
        parent::__construct($name);

        $this->allow(CdmlCommentBlock::class, NewLine::class,
            CdmlInclude::class, CdmlType::class, CdmlEnum::class,
            CdmlDatatype::class, CdmlClass::class, CdmlObject::class);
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