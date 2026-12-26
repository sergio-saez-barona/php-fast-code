<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Ada;

use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;

/**
 * Type extension (tagged type derivation with new fields):
 *   type Name is [abstract] new Parent with record
 *      Field1 : Type1;
 *   end record;
 *
 * Or null extension:
 *   type Name is new Parent with null record;
 */
class AdaTypeExtension extends TextBlock
{
    public static array $sections = [
        "<default>" => "Extension fields (use var-decl to add fields)"
    ];

    private string $name;
    private string $parent;
    private bool $isAbstract;
    private bool $isNullExtension;

    /**
     * @param string $name New type name
     * @param string $parent Parent tagged type
     * @param bool $isAbstract Whether the extension is abstract
     */
    public function __construct(string $name, string $parent, bool $isAbstract = false)
    {
        parent::__construct();

        $this->name = $name;
        $this->parent = $parent;
        $this->isAbstract = $isAbstract;
        $this->isNullExtension = false;
    }

    public function setAbstract(bool $isAbstract = true): self
    {
        $this->isAbstract = $isAbstract;
        return $this;
    }

    /**
     * Marks this as a null extension (with null record)
     */
    public function setNullExtension(bool $isNull = true): self
    {
        $this->isNullExtension = $isNull;
        return $this;
    }

    public function dump(): void
    {
        $abstract = $this->isAbstract ? "abstract " : "";

        if ($this->isNullExtension || !$this->hasContents()) {
            Buffer::put("type {$this->name} is {$abstract}new {$this->parent} with null record;");
        } else {
            Buffer::put("type {$this->name} is {$abstract}new {$this->parent} with record");
            Buffer::tab();

            parent::dump();

            Buffer::untab();
            Buffer::put("end record;");
        }
    }
}
