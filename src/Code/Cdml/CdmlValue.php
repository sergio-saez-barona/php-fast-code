<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Cdml;
/**
 * Builders of the CDML texts used as values, types and cardinalities.
 *
 * The nodes write these texts as given, as the PHP support does with its code arguments.
 */
class CdmlValue
{
    /**
     * A quoted and escaped string
     */
    public static function string(string $text): string
    {
        return '"' . str_replace(["\\", '"', "\r", "\n", "\t"], ["\\\\", '\"', '\r', '\n', '\t'], $text) . '"';
    }

    /**
     * A type expression: @Type
     */
    public static function type(string $type): string
    {
        return "@{$type}";
    }

    /**
     * A record value: { a = 1, b = "x" }. The values are CDML texts.
     *
     * @param array<string, string> $attributes
     */
    public static function record(array $attributes): string
    {
        $items = [];
        foreach ($attributes as $name => $value) {
            $items[] = "{$name} = {$value}";
        }
        return "{ " . implode(", ", $items) . " }";
    }

    /**
     * A list value: [1, 2]. The values are CDML texts.
     *
     * @param string[] $values
     */
    public static function list(array $values): string
    {
        return "[" . implode(", ", $values) . "]";
    }

    /**
     * An object value: Type { a = 1, r <- Other }
     *
     * @param array<string, string> $attributes attribute initializations (CDML texts)
     * @param array<string, string> $references reference initializations (CDML texts)
     */
    public static function object(string $type, array $attributes = [], array $references = []): string
    {
        $items = [];
        foreach ($attributes as $name => $value) {
            $items[] = "{$name} = {$value}";
        }
        foreach ($references as $name => $value) {
            $items[] = "{$name} <- {$value}";
        }
        return empty($items) ? "{$type} {}" : "{$type} { " . implode(", ", $items) . " }";
    }

    /**
     * A list of objects: [T { a = 1 }, T { a = 2 }]. The objects are CDML texts (see object()).
     *
     * @param string[] $objects
     */
    public static function objects(array $objects): string
    {
        return self::list($objects);
    }

    /**
     * Optional cardinality: ?
     */
    public static function optional(): string
    {
        return "?";
    }

    /**
     * Array cardinality: [], [1..], [..5] or [1..5]
     */
    public static function array(?int $min = null, ?int $max = null): string
    {
        if (is_null($min) && is_null($max)) {
            return "[]";
        }
        return "[{$min}..{$max}]";
    }

    /**
     * Map cardinality: {} or { key }
     */
    public static function map(string $key = ""): string
    {
        return $key === "" ? "{}" : "{ {$key} }";
    }

    /**
     * " is a b c" or "" when there is no word
     *
     * @param string[] $words
     */
    public static function flags(array $words): string
    {
        $words = array_values(array_filter($words, fn($word) => $word !== ""));
        return empty($words) ? "" : " is " . implode(" ", $words);
    }

    /**
     * The name as it is written in a model: quoted when it is not an identifier
     */
    public static function name(string $name): string
    {
        return preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $name) ? $name : self::string($name);
    }

    /**
     * A type with its cardinality: "Type", "Type ?", "Type []"
     */
    public static function typed(string $type, string $cardinality = ""): string
    {
        return $cardinality === "" ? $type : "{$type} {$cardinality}";
    }
}
