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

class TSFor extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to the loop body"
    ];

    private Expression|string $arrayName;
    private Expression|string $elementName;
    private bool $useIn = false;

    /**
     * TSFor constructor.
     * @param Expression|string $arrayName
     * @param Expression|string $elementName
     */
    public function __construct(Expression|string $arrayName, Expression|string $elementName)
    {
        parent::__construct();

        $this->arrayName = $arrayName;
        $this->elementName = $elementName;
    }

    public function setUseIn(bool $useIn): TSFor
    {
        $this->useIn = $useIn;
        return $this;
    }

    public function dump(): void
    {
        $arrayName = Expression::string($this->arrayName);
        $elementName = Expression::string($this->elementName);

        if ($this->useIn) {
            Buffer::put("for (const {$elementName} in {$arrayName}) {");
        } else {
            Buffer::put("for ({$elementName} of {$arrayName}) {");
        }
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }
}
