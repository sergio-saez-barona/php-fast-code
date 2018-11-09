<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:34
 */

namespace ItiCps\Support\Code\Cpp;

use ItiCps\Support\Code\NewLine;

class CppClass extends CppBlock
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

        $constants = $this->addBlock()->as("constants");
        $constants->setHeader("public:", true);
        $constants->setFooter(new NewLine(), true);

        $methods = $this->addBlock()->as("methods");
        $methods->addBlock()->as("public")->setHeader("public:", true);;
        $methods->addBlock()->as("protected")->setHeader("protected:", true);;
        $methods->addBlock()->as("private")->setHeader("private:", true);;

        $members = $this->addBlock()->as("members");
        $members->setHeader("private:", true);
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
     * @param string $namespace
     * @return PhpClass
     */
    public function addUse($namespace)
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