<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Tests;

use PHPUnit\Framework\TestCase;
use Ssaezba\AppSupport\Console\Console;
use Ssaezba\AppSupport\Support\Facades\Facade;
use Ssaezba\PhpFastCode\Core\Node;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Facades\Code;
use Ssaezba\PhpFastCode\Facades\CodeFactory;

abstract class CdmlTestCase extends TestCase
{
    protected Console $app;

    protected function setUp(): void
    {
        Facade::clearResolvedInstances();
        $this->app = new Console(__DIR__ . '/app');
        Code::setCurrentLanguage("cdml");
        Buffer::setTabSize(4);
    }

    /**
     * Creates a node of the current language
     */
    protected function node(string $name, ...$arguments): Node
    {
        return CodeFactory::create($name, ...$arguments);
    }

    /**
     * The text a node writes
     */
    protected function render(Node $node): string
    {
        ob_start();
        $node->dump();
        return ob_get_clean();
    }
}
