<?php

namespace Ssaezba\PhpFastCode\Cdml;

use Ssaezba\PhpFastCode\Core\NewLine;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Facades\CodeFactory;

class CdmlSubpackage extends CdmlNamedElement
{
    private ?CdmlCommentBlock $commentBlock = null;
    private string $parentName;

    /**
     * CdmlPackage constructor.
     */
    public function __construct(string $name, string $parent)
    {
        parent::__construct($name);

        $this->parentName = $parent;

        $this->allow(CdmlCommentBlock::class, NewLine::class,
            CdmlInclude::class, CdmlType::class, CdmlEnum::class,
            CdmlDatatype::class, CdmlClass::class, CdmlObject::class);
    }

    public function getParentName(): string
    {
        return $this->parentName;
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
        Buffer::put("subpackage {$this->getName()} of {$this->getParentName()}");
        Buffer::emptyline();
        Buffer::tab();

        parent::dump();

        Buffer::untab();
    }
}