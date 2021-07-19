<?php

namespace ItiCps\Code\C;

use ItiCps\Code\Core\Node;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\Facades\CodeFactory;
use ItiCps\Code\C\CParameter;

class CFunction extends TextBlock
{
    public static $sections = [
        "<default>" => "Adds stuff to function body (only in function definition)"
    ];

    protected $name;
    protected $hasBody = false;
    protected $parameters = [];
    protected $return = "void";

    /**
     * CFunction constructor.
     * @param $name
     * @param bool $functionDefinition
     */
    public function __construct($name, $functionDefinition = false)
    {
        parent::__construct();

        $this->name = $name;
        $this->hasBody = $functionDefinition;
    }

    /**
     * @param string $return
     * @return CFunction
     */
    public function setReturn($return): CFunction
    {
        $this->return = $return;

        return $this;
    }

    /**
     * @param string $name
     * @param string $type
     * @return mixed
     */
    public function addParameter(string $name, string $type = ""): CParameter
    {
        $parameter = new CParameter($name, $type);
        $this->parameters[] = $parameter;

        return $parameter;
    }

    public function dump()
    {
        Buffer::put("{$this->return} {$this->name} (", (count($this->parameters) > 0 && $this->hasBody));
        $this->putParameters($this->hasBody);
        if ($this->hasBody) {
            Buffer::put(") {");
            Buffer::tab();

            parent::dump();

            Buffer::untab();
            Buffer::put("} /* end {$this->name} */");
        } else {
            Buffer::put(");");
        }
    }

    /**
     * @param bool $multiline
     */
    protected function putParameters($multiline = true)
    {
        if (count($this->parameters) == 0) {
            Buffer::put("void", false);
            return;
        }

        if ($multiline) {
            Buffer::tab();
        }

        $list = [];
        foreach ($this->parameters as $parameter) {
            $list[] = $parameter->toString();
        }
        Buffer::put(implode(($multiline) ? ",\n" : ", ", $list), $multiline);

        if ($multiline) {
            Buffer::untab();
        }
    }

    /**
     * @param Node $node
     * @return Node
     * @throws \Exception
     */
    public function appendContents(Node $node): Node
    {
        if (!$this->hasBody) {
            throw new \LogicException("Function declarations do not accept any nested element");
        }

        return parent::appendContents($node);
    }

}
