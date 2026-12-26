<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Java;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;

/**
 * Class JavaForEach
 * @package Ssaezba\PhpFastCode\Core
 */
class JavaForEach extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to the loop body"
    ];

    private Expression|string  $arrayName;
    private Expression|string  $elementType;
    private Expression|string  $elementName;

    /**
     * JavaForEach constructor.
     * @param Expression|string $arrayName
     * @param Expression|string $elementName
     * @param Expression|string $elementType
     */
    public function __construct(Expression|string $arrayName, Expression|string $elementName, Expression|string $elementType)
    {
        parent::__construct();

        $this->arrayName = $arrayName;
        $this->elementType = $elementType;
        $this->elementName = $elementName;
    }

    public function dump(): void
    {
        $arrayName = Expression::string($this->arrayName);
        $elementName = Expression::string($this->elementName);
        $elementType = Expression::string($this->elementType);

        Buffer::put("for ({$elementType} {$elementName} : {$arrayName}) {");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }
}
