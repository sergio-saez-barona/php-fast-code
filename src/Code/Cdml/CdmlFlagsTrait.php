<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Cdml;
/**
 * Flags of the structural elements (attributes and references): visibility, transient, derived, permission
 */
trait CdmlFlagsTrait
{
    private string $visibility = "";
    private bool $transient = false;
    private bool $derived = false;
    private string $permission = "";

    /**
     * @param string $visibility internal, public, protected or private
     */
    public function setVisibility(string $visibility): static
    {
        $this->visibility = $visibility;
        return $this;
    }

    public function setTransient(bool $transient = true): static
    {
        $this->transient = $transient;
        return $this;
    }

    public function setDerived(bool $derived = true): static
    {
        $this->derived = $derived;
        return $this;
    }

    /**
     * @param string $permission readonly or writeonly
     */
    public function setPermission(string $permission): static
    {
        $this->permission = $permission;
        return $this;
    }

    /**
     * The words after `is`, in grammar order
     *
     * @return string[]
     */
    protected function structuralFlags(): array
    {
        return [
            $this->visibility,
            $this->transient ? "transient" : "",
            $this->derived ? "derived" : "",
            $this->permission,
        ];
    }
}
