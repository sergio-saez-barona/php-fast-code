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
 * Record type declaration:
 *   type Name is [abstract] [tagged] [limited] record
 *      Field1 : Type1;
 *      Field2 : Type2;
 *   end record;
 */
class AdaRecord extends TextBlock
{
    public static array $sections = [
        "<default>" => "Record fields (use var-decl to add fields)"
    ];

    protected string $name;
    protected bool $isTagged;
    protected bool $isAbstract;
    protected bool $isLimited;

    public function __construct(string $name, bool $isTagged = false, bool $isAbstract = false, bool $isLimited = false)
    {
        parent::__construct();

        $this->name = $name;
        $this->isTagged = $isTagged;
        $this->isAbstract = $isAbstract;
        $this->isLimited = $isLimited;
    }

    public function setTagged(bool $isTagged = true): self
    {
        $this->isTagged = $isTagged;
        return $this;
    }

    public function setAbstract(bool $isAbstract = true): self
    {
        $this->isAbstract = $isAbstract;
        return $this;
    }

    public function setLimited(bool $isLimited = true): self
    {
        $this->isLimited = $isLimited;
        return $this;
    }

    protected function getQualifiers(): string
    {
        $parts = [];
        if ($this->isAbstract) {
            $parts[] = "abstract";
        }
        if ($this->isTagged) {
            $parts[] = "tagged";
        }
        if ($this->isLimited) {
            $parts[] = "limited";
        }

        return (count($parts) > 0) ? implode(" ", $parts) . " " : "";
    }

    public function dump(): void
    {
        $qualifiers = $this->getQualifiers();

        Buffer::put("type {$this->name} is {$qualifiers}record");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("end record;");
    }
}
