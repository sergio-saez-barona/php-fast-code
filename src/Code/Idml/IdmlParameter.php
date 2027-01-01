<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Idml;

use ErrorException;
use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Idml\Traits\IdmlNamedTrait;
use Ssaezba\AppSupport\Support\Facades\Log;

class IdmlParameter extends Expression
{
    use IdmlNamedTrait;

    const MODE_IN = 0;
    const MODE_OUT = 1;
    const MODE_INOUT = 2;

    private array $modeToStr = [
        self::MODE_IN => "in",
        self::MODE_OUT => "out",
        self::MODE_INOUT => "inout"
    ];

    private string $paramType = "";
    private bool $paramIsReference = false;
    private ?IdmlCardinality $cardinality = null;
    private int $mode = self::MODE_IN;

    /**
     * @param string $paramType
     * @param bool $isReference
     * @param int $mode
     * @param int $cardinality
     * @throws ErrorException
     */
    public function setParameterType(string $paramType, bool $isReference = false,
                                     int    $mode = self::MODE_IN, int $cardinality = IdmlCardinality::EXACTLY_ONE): void
    {
        if (!in_array($mode, [self::MODE_IN, self::MODE_OUT, self::MODE_INOUT])) {
            throw new ErrorException("Invalid paramter mode");
        }

        $this->paramType = $paramType;
        $this->cardinality = new IdmlCardinality($cardinality);
        $this->paramIsReference = $isReference;
        $this->mode = $mode;
    }

    /**
     * @param int $cardinality
     * @return IdmlParameter
     */
    public function setCardinality(int $cardinality): static
    {
        $this->cardinality = new IdmlCardinality($cardinality);
        return $this;
    }

    /**
     * @param int $mode
     * @return IdmlParameter
     */
    public function setMode(int $mode): static
    {
        if (!in_array($mode, [self::MODE_IN, self::MODE_OUT, self::MODE_INOUT])) {
            Log::critical("Invalid parameter mode");
        }

        $this->mode = $mode;

        return $this;
    }

    public function toString(): string
    {
        $cardinality = $this->cardinality->getValue();
        if ($cardinality) {
            $cardinality = " {$cardinality}";
        }

        $paramKind = ($this->paramIsReference) ? "->" : ":";

        $modeStr = $this->modeToStr[$this->mode];
        return "{$modeStr} {$this->name} {$paramKind} {$this->paramType}{$cardinality}";
    }
}