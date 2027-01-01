<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Php;

use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;

class PhpInterface extends TextBlock
{
    private string $name;
    private string $superInterface = "";

    public function __construct(string $name, string $superInterface = "")
    {
        parent::__construct();

        $this->name = $name;
        $this->superInterface = $superInterface;

        $this->addTextBlock()->as("methods");
    }

    public function setSuperInterface(string $superInterface): static
    {
        $this->superInterface = $superInterface;
        return $this;
    }

    public function dump(): void
    {
        Buffer::put("interface {$this->name}", false);
        if ($this->superInterface != "") {
            Buffer::put(" extends {$this->superInterface}", false);
        }
        Buffer::emptyline();
        Buffer::put("{");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }
}
