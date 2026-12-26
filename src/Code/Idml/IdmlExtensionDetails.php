<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Idml;

use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Core\Text;

class IdmlExtensionDetails extends Text
{
    private string $extension;
    private array $values = [];

    /**
     * IdmlExtensionDetails constructor.
     * @param string $extension
     * @param string $key
     * @param string $value
     */
    public function __construct(string $extension, string $key = "", string $value = "")
    {
        $this->extension = $extension;
        if ($key && $value) {
            $this->addValue($key, $value);
        }
    }

    public function addValue(string $key, string $value): void
    {
        $this->values[$key] = $value;
    }

    public function dump(): void
    {
        if (count($this->values) > 1) {
            $pairs = [];
            foreach ($this->values as $key => $value) {
                $pairs = "{$key}=\"{$value}\"";
            }
            $listText = implode(", ", $pairs);

            Buffer::put("with {$this->extension} details {$listText}");
        } else {
            $key = array_key_first($this->values);
            $value = $this->values[$key];
            Buffer::put("with {$this->extension}::{$key} = \"$value\"");
        }
    }
}