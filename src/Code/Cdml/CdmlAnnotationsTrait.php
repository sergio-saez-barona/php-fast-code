<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Cdml;
use Ssaezba\PhpFastCode\Facades\Buffer;

/**
 * Annotations of a model element. Includes the documentation comment.
 */
trait CdmlAnnotationsTrait
{
    use CdmlDocTrait;

    private array $annotations = [];

    /**
     * Adds an annotation: `with Name::key = "value"` (one detail) or `with Name details k = "v", k2 = "w"`
     *
     * @param string $name
     * @param array<string, string> $details key => value (always written as a string)
     */
    public function annotate(string $name, array $details = []): static
    {
        $this->annotations[] = [$name, $details];
        return $this;
    }

    private function annotationLines(): array
    {
        $lines = [];
        foreach ($this->annotations as [$name, $details]) {
            $items = [];
            foreach ($details as $key => $value) {
                $items[] = "{$key} = " . CdmlValue::string((string)$value);
            }
            if (empty($items)) {
                $lines[] = "with {$name}";
            } elseif (count($items) == 1) {
                $lines[] = "with {$name}::{$items[0]}";
            } else {
                $lines[] = "with {$name} details " . implode(", ", $items);
            }
        }
        return $lines;
    }

    /**
     * Writes the documentation, the head and the annotations, one per line one level deeper.
     * The end ("", ";" or " {") goes after the last line.
     */
    protected function dumpElement(string $head, string $end): void
    {
        $this->dumpDoc();
        $lines = $this->annotationLines();
        if (empty($lines)) {
            Buffer::put($head . $end);
            return;
        }
        Buffer::put($head);
        Buffer::tab();
        $last = count($lines) - 1;
        foreach ($lines as $index => $line) {
            Buffer::put($line . (($index == $last) ? $end : ""));
        }
        Buffer::untab();
    }
}
