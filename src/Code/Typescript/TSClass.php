<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 6/10/17
 * Time: 12:39
 */

namespace ItiCps\Code\Typescript;

use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

class TSClass extends TextBlock
{
    private $name = "";
    private $abstract = false;
    private $parentClass = "";
    /**
     * CppClass constructor.
     * @param string $name
     * @param string $superclass
     */
    public function __construct($name)
    {
        parent::__construct();

        $this->name = $name;

        $membersBlock = $this->addTextBlock()->as("members");
        $membersBlock->getFooter()->addNewLine();
        $membersBlock->setConditionalFooter(true);
        $methodsBlock = $this->addTextBlock()->as("methods");
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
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
     */
    public function setAbstract($abstract)
    {
        $this->abstract = $abstract;
    }

    /**
     * @param string $parentClass
     */
    public function setParentClass($parentClass)
    {
        $this->parentClass = $parentClass;
    }


    public function dump()
    {
        $extends= "";
        if ($this->parentClass) {
            $extends = " extends {$this->parentClass}";
        }
        $abstract = "";
        if ($this->abstract) {
            $abstract = "abstract ";
        }
        Buffer::put("export {$abstract}class {$this->getName()}$extends {");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }

}