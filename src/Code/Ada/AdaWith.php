<?php

namespace Ssaezba\PhpFastCode\Ada;

use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

/**
 * with clause, optionally followed by use:
 *   with Package_Name; use Package_Name;
 */
class AdaWith extends Text
{
    private string $packageName;
    private bool $useClause;

    public function __construct(string $packageName, bool $useClause = false)
    {
        $this->packageName = $packageName;
        $this->useClause = $useClause;
    }

    public function getPackageName(): string
    {
        return $this->packageName;
    }

    public function isUseClause(): bool
    {
        return $this->useClause;
    }

    public function setUseClause(bool $useClause = true): self
    {
        $this->useClause = $useClause;
        return $this;
    }

    public function dump(): void
    {
        Buffer::put("with {$this->packageName};", !$this->useClause);
        if ($this->useClause) {
            Buffer::put(" use {$this->packageName};");
        }
    }
}
