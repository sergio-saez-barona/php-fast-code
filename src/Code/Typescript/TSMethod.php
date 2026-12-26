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

class TSMethod extends TextBlock
{
    use ParametersTrait;

    public static array $sections = [
        "<default>" => "Adds stuff to function body (only in function definition)"
    ];

    protected string $name;
    protected string $return = "void";
    protected string $prefix = "";

    /**
     * TSMethod constructor.
     * @param string $name
     */
    public function __construct(string $name)
    {
        parent::__construct();

        $this->name = $name;
    }

    /**
     * @param string $return
     * @return TSMethod
     */
    public function setReturn(string $return): static
    {
        $this->return = $return;

        return $this;
    }

       /**
     * @param string $prefix
     * @return TSMethod
     */
    public function setPrefix(string $prefix): static
    {
        $this->prefix = $prefix;

        return $this;
    }

    public function dump(): void
    {
        if($this->prefix) {
            $prefixStr = "{$this->prefix} ";
        }
        else {
            $prefixStr = "";
        }
        Buffer::put("{$prefixStr}{$this->name} (", false);

        $this->putParameters(false);

        if($this->return) {
            $returnStr = ": {$this->return}";
        }
        else {
            $returnStr = "";
        }
        Buffer::put("){$returnStr} {");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
        Buffer::emptyline();
    }

}
