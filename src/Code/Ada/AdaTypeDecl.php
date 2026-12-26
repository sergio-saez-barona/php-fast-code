<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Ada;

use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

/**
 * Simple type declaration: type Name is <definition>;
 * For record types, use AdaRecord instead.
 */
class AdaTypeDecl extends Text
{
    private string $name;
    private string $definition;

    /**
     * @param string $name Type name
     * @param string $definition Type definition (e.g. "range 0 .. 255", "new Integer", "access String")
     */
    public function __construct(string $name, string $definition)
    {
        $this->name = $name;
        $this->definition = $definition;
    }

    public function setDefinition(string $definition): self
    {
        $this->definition = $definition;
        return $this;
    }

    public function dump(): void
    {
        Buffer::put("type {$this->name} is {$this->definition};");
    }
}
