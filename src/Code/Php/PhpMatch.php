<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Php;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;

/**
 * Represents a PHP match expression.
 *
 * Usage:
 *   $match = $method->addMatch('$typeName');
 *   $match->addMatchArm("'Bar'", "self::createBar(\$eId)");
 *   $match->addMatchArm("'Baz'", "self::createBaz(\$eId)");
 *   $match->setDefault("throw new \\RuntimeException('Unknown type')");
 *
 * Generates:
 *   match ($typeName) {
 *       'Bar' => self::createBar($eId),
 *       'Baz' => self::createBaz($eId),
 *       default => throw new \RuntimeException('Unknown type'),
 *   };
 */
class PhpMatch extends TextBlock
{
    private Expression|string $expression;
    private ?string $assignTo;
    private bool $returnMatch;
    private ?string $defaultExpression = null;

    /**
     * @param Expression|string $expression The expression to match against
     * @param string|null $assignTo Variable to assign the result to (e.g., '$result'), or null
     * @param bool $returnMatch If true, wraps the match in "return match(...)"
     */
    public function __construct(Expression|string $expression, ?string $assignTo = null, bool $returnMatch = false)
    {
        parent::__construct();

        $this->allow(PhpMatchArm::class);

        $this->expression = $expression;
        $this->assignTo = $assignTo;
        $this->returnMatch = $returnMatch;
    }

    /**
     * Sets the default arm expression.
     * @param string $expression The expression for the default arm
     * @return static
     */
    public function setDefault(string $expression): static
    {
        $this->defaultExpression = $expression;
        return $this;
    }

    public function dump(): void
    {
        $expression = Expression::string($this->expression);

        $prefix = "";
        if ($this->returnMatch) {
            $prefix = "return ";
        } elseif ($this->assignTo) {
            $prefix = "{$this->assignTo} = ";
        }

        Buffer::put("{$prefix}match ({$expression}) {");
        Buffer::tab();

        // Arms
        parent::dump();

        // Default arm
        if ($this->defaultExpression !== null) {
            Buffer::put("default => {$this->defaultExpression},");
        }

        Buffer::untab();
        Buffer::put("};");
    }
}
