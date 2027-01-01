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

namespace Ssaezba\PhpFastCode\Python;


use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Core\NewLine;
use Ssaezba\PhpFastCode\Core\TextBlock;

class PyClass extends TextBlock
{
    private string $name;
    private string $superclass;
    private array $imports = [];

    /**
     * PyClass constructor.
     * @param string $name
     * @param string $superclass
     */
    public function __construct(string $name, string $superclass = "")
    {
        parent::__construct();

        $this->name = $name;
        $this->superclass = $superclass;

        /** @var TextBlock $prolog */
        $prolog = $this->addTextBlock()->as("prolog");
        $prolog->getFooter()->addNewLine();
        $prolog->setConditionalFooter(true);

        $constants = $this->addTextBlock()->as("constants");
        $constants->getFooter()->addNewLine();
        $constants->setConditionalFooter(true);

        $members = $this->addTextBlock()->as("members");

        $members->getFooter()->addNewLine();
        $members->setConditionalFooter(true);

        $methods = $this->addTextBlock()->as("methods");
    }

    /**
     * @param string $superclass
     * @return PyClass
     */
    public function setSuperclass(string $superclass): static
    {
        $this->superclass = $superclass;
        return $this;
    }

     /**
     * @param string $classname
     */
    public function addImport(string $classname): void
    {
        $this->imports[$classname] = $classname;
    }

    public function dump(): void
    {
        Buffer::put("class {$this->name}", false);
        if ($this->superclass != "") {
            Buffer::put(" ({$this->superclass})", false);
        }
        Buffer::put(":");
        Buffer::tab();

        if (count($this->imports) > 0) {
            foreach ($this->imports as $classname) {
                Buffer::put("import {$classname};");
            }
            Buffer::emptyline();
        }

        parent::dump();

        Buffer::untab();
    }
}