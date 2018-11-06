<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:34
 */

namespace ItiCps\Support\Code\Php;


use ItiCps\Support\Code\NewLine;

class PhpClass extends PhpBlock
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

        $prolog= $this->addBlock()->as("prolog");
        $prolog->setFooter(new NewLine(), true);

        $constants= $this->addBlock()->as("constants");
        $constants->setFooter(new NewLine(), true);

        $members = $this->addBlock()->as("members");
        $members->addBlock()->as("public");
        $members->addBlock()->as("protected");
        $members->addBlock()->as("private");

        $this->addNewLine();

        $methods = $this->addBlock()->as("methods");
        $methods->addBlock()->as("public");
        $methods->addBlock()->as("protected");
        $methods->addBlock()->as("private");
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
            $this->put("namespace {$this->namespace};");
            $this->emptyline();
        }

        if (count($this->uses) > 0) {
            foreach ($this->uses as $classname) {
                $this->put("use {$classname};");
            }
            $this->emptyline();
        }

        if ($this->isAbstract()) {
            $this->put("abstract ", false);
        }

        $this->put("class {$this->name}", false);
        if ($this->superclass != "") {
            $this->put(" extends {$this->superclass}", false);
        }
        $this->emptyline(); // newline after class declaration
        $this->put("{");
        $this->tab();

        parent::dump();

        $this->untab();
        $this->put("}");
    }

}