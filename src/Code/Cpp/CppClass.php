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

namespace Ssaezba\PhpFastCode\Cpp;

use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Facades\CodeFactory;

class CppClass extends TextBlock
{

    private string $name;
    private array $superclasses;
    private bool $abstract = false;

    /**
     * CppClass constructor.
     * @param string $name
     * @param array $superclasses
     */
    public function __construct(string $name, array $superclasses = [])
    {
        parent::__construct();

        $this->name = $name;
        $this->superclasses = $superclasses;

        $header = CodeFactory::createTextBlock();
        $header->addUntab();
        $header->addString("public:");
        $header->addTab();

        $visibilityBlock = $this->addTextBlock()->as("constants");
        $visibilityBlock->setHeader($header);
        $visibilityBlock->setConditionalHeader(true);
        $visibilityBlock->getFooter()->addNewLine();
        $visibilityBlock->setConditionalFooter(true);

        $methods = $this->addTextBlock()->as("methods");

        $header = CodeFactory::createTextBlock();
        $header->addUntab();
        $header->addString("public:");
        $header->addTab();
        
        $visibilityBlock = $methods->addTextBlock()->as("public");
        $visibilityBlock->setHeader($header);
        $visibilityBlock->setConditionalHeader(true);

        $header = CodeFactory::createTextBlock();
        $header->addUntab();
        $header->addString("protected:");
        $header->addTab();

        $visibilityBlock = $methods->addTextBlock()->as("protected");
        $visibilityBlock->setHeader($header);
        $visibilityBlock->setConditionalHeader(true);

        $header = CodeFactory::createTextBlock();
        $header->addUntab();
        $header->addString("private:");
        $header->addTab();
        
        $visibilityBlock = $methods->addTextBlock()->as("private");
        $visibilityBlock->setHeader($header);
        $visibilityBlock->setConditionalHeader(true);

        $header = CodeFactory::createTextBlock();
        $header->addUntab();
        $header->addString("private:");
        $header->addTab();
        
        $visibilityBlock =  $this->addTextBlock()->as("members");
        $visibilityBlock->setHeader($header);
        $visibilityBlock->setConditionalHeader(true);
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $superclass
     */
    public function addSuperclass($superclass): void
    {
        $this->superclasses[] = $superclass;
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
     * @return CppClass
     */
    public function setAbstract(bool $abstract): static
    {
        $this->abstract = $abstract;

        return $this;
    }

    public function dump(): void
    {
        Buffer::put("class {$this->name}", false);
        $first = true;
        foreach($this->superclasses as $superclass) {
            if($first) {
                $first = false;
                Buffer::put(" : public {$superclass}", false);
            }
            else {
                Buffer::put(", {$superclass}", false);
            }
        }
        Buffer::put(" {");
        Buffer::emptyline(); // newline after class declaration
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("};");
    }
}
