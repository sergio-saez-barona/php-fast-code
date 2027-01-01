<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Ada;

use Ssaezba\PhpFastCode\Core\Expression;

/**
 * Ada aggregate (tuple) expression.
 *
 * Positional (numeric keys):
 *   (value1, value2, value3)
 *
 * Named (string keys):
 *   (Key1 => value1, Key2 => value2)
 *
 * Accepts an array in the constructor or values can be added incrementally.
 */
class AdaTuple extends Expression
{
    private array $items = [];

    /**
     * @param array $items Numeric-indexed for positional, string-indexed for named
     */
    public function __construct(array $items = [])
    {
        foreach ($items as $key => $value) {
            $this->items[$key] = $value;
        }
    }

    /**
     * Adds a positional value.
     */
    public function addValue($value): self
    {
        $this->items[] = $value;
        return $this;
    }

    /**
     * Adds a named component.
     */
    public function addNamed(string $name, $value): self
    {
        $this->items[$name] = $value;
        return $this;
    }

    public function isEmpty(): bool
    {
        return count($this->items) === 0;
    }

    public function toString(): string
    {
        $parts = [];
        foreach ($this->items as $key => $value) {
            $val = Expression::string($value);
            if (is_string($key)) {
                $parts[] = "{$key} => {$val}";
            } else {
                $parts[] = $val;
            }
        }

        return "(" . implode(", ", $parts) . ")";
    }
}
