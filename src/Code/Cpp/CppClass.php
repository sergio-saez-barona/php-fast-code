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
    private $namespace = "";
    private $uses = [];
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
        $header->setConditionalHeader(true);
        $header->setConditionalFooter(true);
        $header->addUntab();
        $header->addString("public:");
        $header->addTab();
        $this->addTextBlock()->as("constants")
            ->setHeader($header)
            ->getFooter()->addNewLine();

        $methods = $this->addTextBlock()->as("methods");

        $header = CodeFactory::createTextBlock();
        $header->setConditionalHeader(true);
        $header->addUntab();
        $header->addString("public:");
        $header->addTab();
        $methods->addTextBlock()->as("public")
            ->setHeader($header);

        $header = CodeFactory::createTextBlock();
        $header->setConditionalHeader(true);
        $header->addUntab();
        $header->addString("protected:");
        $header->addTab();
        $methods->addTextBlock()->as("protected")
            ->setHeader($header);

        $header = CodeFactory::createTextBlock();
        $header->setConditionalHeader(true);
        $header->addUntab();
        $header->addString("private:");
        $header->addTab();
        $methods->addTextBlock()->as("private")
            ->setHeader($header);

        $header = CodeFactory::createTextBlock();
        $header->setConditionalHeader(true);
        $header->addUntab();
        $header->addString("private:");
        $header->addTab();
        $members = $this->addTextBlock()->as("members")
            ->setHeader($header);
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
     * @param string $namespace
     * @return CppClass
     */
    public function setNamespace($namespace): CppClass
    {
        $this->namespace = $namespace;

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

    /**
     * @param string $namespace
     * @return CppClass
     */
    public function addUse($namespace): CppClass
    {
        $this->uses[$namespace] = $namespace;

        return $this;
    }

    public function dump()
    {
        if ($this->namespace != "") {
            Buffer::put("namespace {$this->namespace} {");
            Buffer::emptyline();
        }

        if (count($this->uses) > 0) {
            foreach ($this->uses as $namespace) {
                Buffer::put("using namespace {$namespace};");
            }
            Buffer::emptyline();
        }

//        if ($this->isAbstract()) {
//            Buffer::put("abstract ", false);
//        }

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

        if ($this->namespace != "") {
            Buffer::emptyline();
            Buffer::put("}");
        }

    }

}
