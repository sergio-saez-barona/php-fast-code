<?php

namespace ItiCps\Code\Php;

use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

/**
 * Represents a single arm of a PHP match expression.
 * Example: 'value' => expression,
 */
class PhpMatchArm extends TextBlock
{
    private string $pattern;
    private string $expression;

    /**
     * @param string $pattern The match pattern (e.g., "'Bar'", "Foo::eType")
     * @param string $expression The result expression (e.g., "self::createBar(\$eId, \$eResource)")
     */
    public function __construct(string $pattern, string $expression)
    {
        parent::__construct();

        $this->pattern = $pattern;
        $this->expression = $expression;
    }

    public function dump(): void
    {
        Buffer::put("{$this->pattern} => {$this->expression},");
    }
}
