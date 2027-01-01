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

class PhpClass extends TextBlock
{
    private string $name;
    private string $superclass;
    private bool $abstract = false;
    private bool $final = false;

    /**
     * For Traits
     * @var string[]
     */
    private array $uses = [];
    /**
     * Implemented interfaces
     * @var string[]
     */
    private array $interfaces = [];

    /**
     * PhpClass constructor.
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
        $members->addTextBlock()->as("public");
        $members->addTextBlock()->as("protected");
        $members->addTextBlock()->as("private");

        $members->getFooter()->addNewLine();
        $members->setConditionalFooter(true);

        $methods = $this->addTextBlock()->as("methods");
        $methods->addTextBlock()->as("public");
        $methods->addTextBlock()->as("protected");
        $methods->addTextBlock()->as("private");
    }

    /**
     * @param string $superclass
     * @return static
     */
    public function setSuperclass(string $superclass): static
    {
        $this->superclass = $superclass;
        return $this;
    }

    /**
     * @return bool
     */
    public function isAbstract(): bool
    {
        return $this->abstract;
    }

    /**
     * @param bool $abstract
     * @return static
     */
    public function setAbstract(bool $abstract): static
    {
        $this->abstract = $abstract;
        return $this;
    }

    public function isFinal(): bool
    {
        return $this->final;
    }

    public function setFinal(bool $final): static
    {
        $this->final = $final;
        return $this;
    }

    /**
     * @param string $trait
     * @return static
     */
    public function addUse(string $trait): static
    {
        $this->uses[$trait] = $trait;
        return $this;
    }

    /**
     * Adds an interface to the implements clause (in the order of the calls, without duplicates)
     * @param string $interface
     * @return static
     */
    public function addInterface(string $interface): static
    {
        $this->interfaces[$interface] = $interface;
        return $this;
    }
    /**
     * @return string[]
     */
    public function getInterfaces(): array
    {
        return array_values($this->interfaces);
    }
    public function dump(): void
    {
        if ($this->isAbstract()) {
            Buffer::put("abstract ", false);
        } elseif ($this->isFinal()) {
            Buffer::put("final ", false);
        }

        Buffer::put("class {$this->name}", false);
        if ($this->superclass != "") {
            Buffer::put(" extends {$this->superclass}", false);
        }
        if (count($this->interfaces) > 0) {
            Buffer::put(" implements " . implode(", ", $this->interfaces), false);
        }
        Buffer::emptyline(); // newline after class declaration
        Buffer::put("{");
        Buffer::tab();

        if (count($this->uses) > 0) {
            foreach ($this->uses as $trait) {
                Buffer::put("use {$trait};");
            }
            Buffer::emptyline();
        }

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }
}