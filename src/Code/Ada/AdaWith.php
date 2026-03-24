<?php

namespace ItiCps\Code\Ada;

use ItiCps\Code\Core\Text;
use ItiCps\Code\Facades\Buffer;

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
        parent::__construct();

        $this->packageName = $packageName;
        $this->useClause = $useClause;
    }

    public function setUseClause(bool $useClause = true): self
    {
        $this->useClause = $useClause;
        return $this;
    }

    public function dump(): void
    {
        Buffer::put("with {$this->packageName};");
        if ($this->useClause) {
            Buffer::put("use {$this->packageName};");
        }
    }
}
