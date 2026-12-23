<?php


namespace Ssaezba\PhpFastCode\Cdml;

use Ssaezba\PhpFastCode\Core\NewLine;use Ssaezba\PhpFastCode\Facades\Buffer;use Ssaezba\PhpFastCode\Cdml\Traits\CdmlFlagsTrait;

class CdmlClass extends CdmlModelElement
{
    use CdmlFlagsTrait;

    private string $parentClass;

    public function __construct(string $name, string $parentElement = "")
    {
        parent::__construct($name);
        $this->parentClass = $parentElement;

        $this->allow(CdmlCommentLine::class, CdmlCommentBlock::class, NewLine::class,
            CdmlAttributeMember::class, CdmlReferenceMember::class,
            CdmlOperationMember::class, CdmlMemberInitialization::class);
    }

    /**
     * @param string $parentClass
     * @return CdmlClass
     */
    public function setParentClass(string $parentClass): static
    {
        $this->parentClass = $parentClass;
        return $this;
    }

    public function dump(): void
    {
        Buffer::put("class {$this->name}", false);
        if ($this->parentClass) {
            Buffer::put(" extends {$this->parentClass}", false);
        }
        $this->dumpFlags();
        $this->dumpExtensions();

        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::emptyline();
    }
}