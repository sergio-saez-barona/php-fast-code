<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Python;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;

/**
 * Class PyFor
 * @package Ssaezba\PhpFastCode\Core
 */
class PyFor extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to the loop body"
    ];

    private Expression|string $arrayName;
    private Expression|string $elementName;

    /**
     * PyFor constructor.
     * @param Expression|string $arrayName
     * @param Expression|string $elementName
     */
    public function __construct(Expression|string $arrayName, Expression|string $elementName)
    {
        parent::__construct();

        $this->arrayName = $arrayName;
        $this->elementName = $elementName;
    }

    public function dump(): void
    {
        $arrayName = Expression::string($this->arrayName);
        $elementName = Expression::string($this->elementName);

        Buffer::put("for {$elementName} in {$arrayName}:");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
    }
}
