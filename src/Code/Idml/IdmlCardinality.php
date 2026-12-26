<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Idml;

use Ssaezba\AppSupport\Support\Facades\Log;

class IdmlCardinality
{
    const EXACTLY_ONE = 0;
    const ZERO_OR_ONE = 1;
    const ZERO_OR_MORE = 2;
    const ONE_OR_MORE = 3;

    private int $cardinality = self::EXACTLY_ONE;

    private static array $values = [
        self::EXACTLY_ONE => "",
        self::ZERO_OR_ONE => "?",
        self::ZERO_OR_MORE => "*",
        self::ONE_OR_MORE => "+"
    ];

    public function __construct(int $cardinality = self::EXACTLY_ONE)
    {
        if (!isset(self::$values[$cardinality])) {
            Log::critical("Invalid cardinality");
        }
        $this->cardinality = $cardinality;
    }

    public function getValue(): string
    {
        return self::$values[$this->cardinality];
    }
}