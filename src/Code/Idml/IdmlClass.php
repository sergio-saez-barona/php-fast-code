<?php


namespace ItiCps\Code\Idml;

use ItiCps\Code\Core\NewLine;use ItiCps\Code\Facades\Buffer;use ItiCps\Code\Idml\Traits\IdmlFlagsTrait;

class IdmlClass extends IdmlModelElement
{
    use IdmlFlagsTrait;

    private string $parentClass;

    public function __construct(string $name, string $parentElement = "")
    {
        parent::__construct($name);
        $this->parentClass = $parentElement;

        $this->allow(IdmlCommentLine::class, IdmlCommentBlock::class, NewLine::class,
            IdmlAttributeMember::class, IdmlReferenceMember::class,
            IdmlOperationMember::class, IdmlMemberInitialization::class);
    }

    /**
     * @param string $parentClass
     * @return IdmlClass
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