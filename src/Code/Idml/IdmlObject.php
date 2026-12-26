<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Idml;

use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Idml\Traits\IdmlFlagsTrait;

class IdmlObject extends IdmlModelElement
{
    use IdmlFlagsTrait;

    private string $parentElement;
    private bool $isExtension;

    public function __construct(string $name, string $parentElement, bool $isExtension = false)
    {
        parent::__construct($name);
        $this->parentElement = $parentElement;
        $this->isExtension = $isExtension;

        $this->allow(IdmlMemberInitialization::class);
    }

    /**
     * @param string $parentElement
     * @return IdmlObject
     */
    public function setParentElement(string $parentElement): static
    {
        $this->parentElement = $parentElement;
        return $this;
    }

    /**
     * @param bool $isExtension
     * @return IdmlObject
     */
    public function setIsExtension(bool $isExtension): static
    {
        $this->isExtension = $isExtension;
        return $this;
    }

    public function dump(): void
    {
        Buffer::put("object {$this->name}", false);
        if ($this->isExtension) {
            Buffer::put(" extends {$this->parentElement}", false);
        } else {
            Buffer::put(" implements {$this->parentElement}", false);
        }
        $this->dumpFlags();
        $this->dumpExtensions();

        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::emptyline();
    }

}