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
 * Date: 6/10/17
 * Time: 12:39
 */

namespace Ssaezba\PhpFastCode\Typescript;

use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;

class TSClass extends TextBlock
{
    private string $name = "";
    private bool $exported = true;
    private bool $abstract = false;
    private string $parentClass = "";
    /**
     * CppClass constructor.
     * @param string $name
     */
    public function __construct(string $name)
    {
        parent::__construct();

        $this->name = $name;

        $membersBlock = $this->addTextBlock()->as("members");
        $membersBlock->getFooter()->addNewLine();
        $membersBlock->setConditionalFooter(true);
        $methodsBlock = $this->addTextBlock()->as("methods");
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setAbstract(bool $abstract): static
    {
        $this->abstract = $abstract;
        return $this;
    }

    public function setExported(bool $exported): TSClass
    {
        $this->exported = $exported;
        return $this;
    }

    /**
     * @param string $parentClass
     */
    public function setParentClass(string $parentClass): static
    {
        $this->parentClass = $parentClass;
        return $this;
    }


    public function dump(): void
    {
        $export = "";
        if ($this->exported) {
            $export = "export ";
        }

        $abstract = "";
        if ($this->abstract) {
            $abstract = "abstract ";
        }

        $extends= "";
        if ($this->parentClass) {
            $extends = " extends {$this->parentClass}";
        }

        Buffer::put("{$export}{$abstract}class {$this->getName()}$extends {");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }

}