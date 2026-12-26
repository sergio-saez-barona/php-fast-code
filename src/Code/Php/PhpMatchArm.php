<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Php;

use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;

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
