<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:34
 */

namespace ItiCps\Code\Cpp;

use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\Facades\CodeFactory;

class CppClass extends TextBlock
{

    private $name = "";
    private $superclasses = [];
    private $abstract = false;

    /**
     * CppClass constructor.
     * @param string $name
     * @param string $superclass
     */
    public function __construct($name, $superclasses = [])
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
     * @return CppClass
     */
    public function addSuperclass($superclass): CppClass
    {
        $this->superclasses[] = $superclass;

        return $this;
    }

    /**
     * @return bool
     */
    public function isAbstract()
    {
        return $this->abstract;
    }

    /**
     * @param bool $abstract
     * @return CppClass
     */
    public function setAbstract($abstract): CppClass
    {
        $this->abstract = $abstract;

        return $this;
    }

    public function dump()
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
