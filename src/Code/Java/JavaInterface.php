<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:34
 */

namespace ItiCps\Code\Java;


use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\Core\NewLine;
use ItiCps\Code\Core\TextBlock;

class JavaInterface extends TextBlock
{
    private $name = "";
    private $namespace = "";
    /**
     * JavaInterface constructor.
     * @param string $name
     * @param string $superclass
     */
    public function __construct($name)
    {
        parent::__construct();

        $this->name = $name;

        $methods = $this->addTextBlock()->as("methods");
        $methods->addTextBlock()->as("public");
        $methods->addTextBlock()->as("protected");
        $methods->addTextBlock()->as("private");
    }

    /**
     * @param string $namespace
     * @return JavaInterface
     */
    public function setNamespace($namespace)
    {
        $this->namespace = $namespace;
        return $this;
    }

    public function dump()
    {
        if ($this->namespace != "") {
            Buffer::put("namespace {$this->namespace};");
            Buffer::emptyline();
        }

        Buffer::put("interface {$this->name}", false);
        Buffer::emptyline(); // newline after class declaration
        Buffer::put("{");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }
}