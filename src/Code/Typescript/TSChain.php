<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Typescript;

use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;

class TSChain extends TextBlock
{
    use ParametersTrait;

    private string $chain;
    private string $function;
    private string $end;

    /**
     * @param string $chain
     * @param string $function
     * @param string $end
     */
    public function __construct(string $chain, string $function, string $end = "")
    {
        parent::__construct();

        $this->chain = $chain;
        $this->function = $function;
        $this->end = $end;
    }

    public function dump(): void
    {
        Buffer::tab();
        Buffer::put(".{$this->chain}( {$this->function}(", false);
        $this->putParameters(false);
        Buffer::put(") => {");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}){$this->end}");
        Buffer::untab();
    }

}