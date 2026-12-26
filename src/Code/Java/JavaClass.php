<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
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

class JavaClass extends TextBlock
{

    private string $name;
    private string $superclass;
    private array $interfaces = [];
    private bool $abstract = false;

    /**
     * JavaClass constructor.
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
     * @return JavaClass
     */
    public function setSuperclass($superclass): static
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
     * @return JavaClass
     */
    public function setAbstract($abstract): static
    {
        $this->abstract = $abstract;
        return $this;
    }


    /**
     * @param string $interfacename
     */
    public function addInterface(string $interfacename): void
    {
        $this->interfaces[$interfacename] = $interfacename;
    }

    public function dump(): void
    {
        Buffer::put("public ", false);
        if ($this->isAbstract()) {
            Buffer::put("abstract ", false);
        }

        Buffer::put("class {$this->name}", false);
        if ($this->superclass != "") {
            Buffer::put(" extends {$this->superclass}", false);
        }
        if (count($this->interfaces) > 0) {
            Buffer::put(" implements", false);
            foreach ($this->interfaces as $interfacename) {
                Buffer::put(" {$interfacename}");
            }
        }

        Buffer::emptyline(); // newline after class declaration
        Buffer::put("{");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }

}