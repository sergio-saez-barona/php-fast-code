<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Typescript;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;

class TSForEach extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to the loop body"
    ];

    private Expression|string $arrayName;
    private Expression|string $elementName;
    private Expression|string $elementType;

    /**
     * TSForEach constructor.
     * @param Expression|string $arrayName
     * @param Expression|string $elementName
     * @param Expression|string $elementType
     */
    public function __construct(Expression|string $arrayName, Expression|string $elementName, Expression|string $elementType)
    {
        parent::__construct();

        $this->arrayName = $arrayName;
        $this->elementName = $elementName;
        $this->elementType = $elementType;
    }

    public function dump(): void
    {
        $arrayName = Expression::string($this->arrayName);
        $elementName = Expression::string($this->elementName);
        $elementType = Expression::string($this->elementType);

        Buffer::put("{$arrayName}.forEach(({$elementName}: {$elementType}) => {");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("});");
    }
}
