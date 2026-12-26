<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Cpp;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;

/**
 * Class CppForEach
 * @package Ssaezba\PhpFastCode\Core
 */
class CppForEach extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to the loop body"
    ];

    private Expression|string $arrayName;
    private Expression|string $arrayType;
    private Expression|string $elementName;

    /**
     * CppForEach constructor.
     * @param Expression|string $arrayName
     * @param Expression|string $arrayType
     * @param Expression|string $elementName
     */
    public function __construct(Expression|string  $arrayName, Expression|string  $arrayType, Expression|string  $elementName)
    {
        parent::__construct();

        $this->arrayName = $arrayName;
        $this->arrayType = $arrayType;
        $this->elementName = $elementName;
    }

    public function dump(): void
    {
        $arrayName = Expression::string($this->arrayName);
        $arrayType = Expression::string($this->arrayType);
        $elementName = Expression::string($this->elementName);

        Buffer::put("for ({$arrayType} {$arrayName} : {$elementName}) {");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }
}
