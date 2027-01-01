<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:34
 */

namespace Ssaezba\PhpFastCode\Java;


use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Core\NewLine;
use Ssaezba\PhpFastCode\Core\TextBlock;

class JavaInterface extends TextBlock
{
    private string $name;
    private string $namespace = "";
    /**
     * JavaInterface constructor.
     * @param string $name
     */
    public function __construct(string $name)
    {
        parent::__construct();

        $this->name = $name;

        $methods = $this->addTextBlock()->as("methods");
        $methods->addTextBlock()->as("public");
        $methods->addTextBlock()->as("protected");
        $methods->addTextBlock()->as("private");
    }

    /**
     * @param string $namespace
     * @return JavaInterface
     */
    public function setNamespace(string $namespace): static
    {
        $this->namespace = $namespace;
        return $this;
    }

    public function dump(): void
    {
        if ($this->namespace != "") {
            Buffer::put("namespace {$this->namespace};");
            Buffer::emptyline();
        }

        Buffer::put("interface {$this->name}", false);
        Buffer::emptyline(); // newline after class declaration
        Buffer::put("{");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }
}