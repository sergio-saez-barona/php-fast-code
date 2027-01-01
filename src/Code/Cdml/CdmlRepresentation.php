<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Cdml;
use Ssaezba\PhpFastCode\Core\Text;

class CdmlRepresentation extends Text
{
    use CdmlAnnotationsTrait;

    /**
     * @param string $language
     * @param string $nativeType
     * @param string|null $default CDML text (see CdmlValue)
     * @param string $kind plain string after `is` (aliased, reference)
     * @param string[] $requires
     */
    public function __construct(private string $language, private string $nativeType,
                                private ?string $default = null, private string $kind = "",
                                private array $requires = [])
    {
    }

    public function dump(): void
    {
        $text = "in " . CdmlValue::string($this->language) . " as " . CdmlValue::string($this->nativeType);
        if (!is_null($this->default)) {
            $text .= " = {$this->default}";
        }
        $text .= CdmlValue::flags([$this->kind]);
        if (!empty($this->requires)) {
            $text .= " requires " . implode(", ", array_map([CdmlValue::class, "string"], $this->requires));
        }
        $this->dumpElement($text, ";");
    }
}
