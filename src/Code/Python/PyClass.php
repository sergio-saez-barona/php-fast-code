<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:34
 */

namespace ItiCps\Code\Python;


use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\Core\NewLine;
use ItiCps\Code\Core\TextBlock;

class PyClass extends TextBlock
{
    private $name = "";
    private $superclass = "";
    private $imports = [];

    /**
     * PyClass constructor.
     * @param string $name
     * @param string $superclass
     */
    public function __construct($name, string $superclass = "")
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

        $members->getFooter()->addNewLine();
        $members->setConditionalFooter(true);

        $methods = $this->addTextBlock()->as("methods");
    }

    /**
     * @param string $superclass
     * @return PyClass
     */
    public function setSuperclass($superclass)
    {
        $this->superclass = $superclass;
        return $this;
    }

     /**
     * @param string $classname
     * @return PyClass
     */
    public function addImport($classname)
    {
        $this->imports[$classname] = $classname;
        return $this;
    }

    public function dump()
    {
        Buffer::put("class {$this->name}", false);
        if ($this->superclass != "") {
            Buffer::put(" ({$this->superclass})", false);
        }
        Buffer::put(":");
        Buffer::tab();

        if (count($this->imports) > 0) {
            foreach ($this->imports as $classname) {
                Buffer::put("import {$classname};");
            }
            Buffer::emptyline();
        }

        parent::dump();

        Buffer::untab();
    }
}