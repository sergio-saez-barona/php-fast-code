<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:34
 */

namespace ItiCps\Code\Php;


use ItiCps\Code\Facades\CodeFactory;
use ItiCps\Code\Core\NewLine;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

class PhpClass extends TextBlock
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

        $prolog = $this->addTextBlock()->as("prolog");
        $newline = CodeFactory::create("text-block");
        $newline->addNewLine();
        $prolog->setFooter($newline, true);

        $constants = $this->addTextBlock()->as("constants");
        $newline = CodeFactory::create("text-block");
        $newline->addNewLine();
        $constants->setFooter($newline, true);

        $members = $this->addTextBlock()->as("members");
        $members->addTextBlock()->as("public");
        $members->addTextBlock()->as("protected");
        $members->addTextBlock()->as("private");

        $newline = CodeFactory::create("text-block");
        $newline->addNewLine();
        $members->setFooter($newline, true);

        $methods = $this->addTextBlock()->as("methods");
        $methods->addTextBlock()->as("public");
        $methods->addTextBlock()->as("protected");
        $methods->addTextBlock()->as("private");
    }

    /**
     * @param string $superclass
     * @return PhpClass
     */
    public function setSuperclass($superclass)
    {
        $this->superclass = $superclass;
        return $this;
    }

    /**
     * @param string $namespace
     * @return PhpClass
     */
    public function setNamespace($namespace)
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
     */
    public function setAbstract($abstract)
    {
        $this->abstract = $abstract;
        return $this;
    }

    /**
     * @param string $classname
     * @return PhpClass
     */
    public function addUse($classname)
    {
        $this->uses[$classname] = $classname;
        return $this;
    }

    public function dump()
    {
        if ($this->namespace != "") {
            Buffer::put("namespace {$this->namespace};");
            Buffer::emptyline();
        }

        if (count($this->uses) > 0) {
            foreach ($this->uses as $classname) {
                Buffer::put("use {$classname};");
            }
            Buffer::emptyline();
        }

        if ($this->isAbstract()) {
            Buffer::put("abstract ", false);
        }

        Buffer::put("class {$this->name}", false);
        if ($this->superclass != "") {
            Buffer::put(" extends {$this->superclass}", false);
        }
        Buffer::emptyline(); // newline after class declaration
        Buffer::put("{");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }

}