<?php

namespace ItiCps\Code\C;

use ItiCps\Code\Core\Text;
use ItiCps\Code\Facades\Buffer;

class CTypedef extends Text
{
    private string $type;
    private string $alias;

    public function __construct(string $type, string $alias)
    {
        $this->type = $type;
        $this->alias = $alias;
    }

    public function dump(): void
    {
        Buffer::put("typedef {$this->type} {$this->alias};");
    }
}
