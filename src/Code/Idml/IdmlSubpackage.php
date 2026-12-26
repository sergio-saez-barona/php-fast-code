<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Idml;

use Ssaezba\PhpFastCode\Core\NewLine;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Facades\CodeFactory;

class IdmlSubpackage extends IdmlNamedElement
{
    private ?IdmlCommentBlock $commentBlock = null;
    private string $parentName;

    /**
     * IdmlPackage constructor.
     */
    public function __construct(string $name, string $parent)
    {
        parent::__construct($name);

        $this->parentName = $parent;

        $this->allow(IdmlCommentBlock::class, NewLine::class,
            IdmlInclude::class, IdmlType::class, IdmlEnum::class,
            IdmlDatatype::class, IdmlClass::class, IdmlObject::class);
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