<?php

namespace ItiCps\Code\Ada;

use ItiCps\Code\Core\Text;
use ItiCps\Code\Facades\Buffer;

/**
 * Subtype declaration: subtype Name is Base_Type [constraint];
 */
class AdaSubtypeDecl extends Text
{
    private string $name;
    private string $definition;

    /**
     * @param string $name Subtype name
     * @param string $definition e.g. "Integer range 1 .. 100"
     */
    public function __construct(string $name, string $definition)
    {
        parent::__construct();

        $this->name = $name;
        $this->definition = $definition;
    }

    public function dump(): void
    {
        Buffer::put("subtype {$this->name} is {$this->definition};");
    }
}
