<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:34
 */

namespace ItiCps\Code\Cpp;

use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\CodeFactory;

class CppClass extends TextBlock
{

    private $name = "";
    private $superclass = "";
    private $namespace = "";
    private $uses = [];
    private $abstract = false;

    /**
     * PhpClass constructor.
     * @param string $name
     * @param string $superclass
     */
    public function __construct($name, $superclass = "")
    {
        parent::__construct();

        $this->name = $name;
        $this->superclass = $superclass;

        $this->addTextBlock()->as("constants")
            ->setHeader("public:", true)
            ->setFooter(CodeFactory::createNewLine(), true);

        $methods = $this->addTexBlock()->as("methods");
        $methods->addTextBlock()->as("public")
            ->setHeader("public:", true);
        $methods->addTextBlock()->as("protected")
            ->setHeader("protected:", true);
        $methods->addTextBlock()->as("private")
            ->setHeader("private:", true);

        $members = $this->addTextBlock()->as("members")
            ->setHeader("private:", true);
    }

    /**
     * @param string $superclass
     * @return CppClass
     */
    public function setSuperclass($superclass): CppClass
    {
        $this->superclass = $superclass;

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
            $this->put("namespace {$this->namespace} {");
            $this->emptyline();
        }

        if (count($this->uses) > 0) {
            foreach ($this->uses as $namespace) {
                $this->put("using namespace {$namespace};");
            }
            $this->emptyline();
        }

//        if ($this->isAbstract()) {
//            $this->put("abstract ", false);
//        }

        $this->put("class {$this->name}", false);
        if ($this->superclass != "") {
            $this->put(" : public {$this->superclass}", false);
        }
        $this->put("{");
        $this->emptyline(); // newline after class declaration
        $this->tab();

        parent::dump();

        $this->untab();
        $this->put("}");

        if ($this->namespace != "") {
            $this->emptyline();
            $this->put("}");
        }

    }

}