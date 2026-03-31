<?php

namespace ItiCps\Code\Ada;

use ItiCps\Code\Core\Node;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\Facades\CodeFactory;

class AdaProcedure extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to procedure body (only in procedure definition)"
    ];

    protected string $name;
    protected bool $hasBody;
    protected array $parameters = [];

    public function __construct(string $name, bool $hasBody = false)
    {
        parent::__construct();

        $this->name = $name;
        $this->hasBody = $hasBody;

        if ($this->hasBody) {
            /** @var TextBlock $decls */
            $decls = CodeFactory::createTextBlock();
            $this->setPlace($decls, "decls");
        }
    }

    public function addParameter(string $name, string $type = "", string $mode = ""): AdaParameter
    {
        $parameter = new AdaParameter($name, $type, $mode);
        $this->parameters[] = $parameter;

        return $parameter;
    }

    public function dump(): void
    {
        Buffer::put("procedure {$this->name}", false);
        $this->putParameters();

        if ($this->hasBody) {
            Buffer::put(" is");
            Buffer::tab();

            // local declarations
            $this->getPlace("decls")->dump();

            Buffer::untab();
            Buffer::put("begin");
            Buffer::tab();

            parent::dump();

            Buffer::untab();
            Buffer::put("end {$this->name};");
            Buffer::emptyline();
        } else {
            Buffer::put(";");
        }
    }

    protected function putParameters()
    {
        if (count($this->parameters) == 0) {
            return;
        }

        $list = [];
        foreach ($this->parameters as $parameter) {
            $list[] = $parameter->toString();
        }

        if (count($this->parameters) > 1 && $this->hasBody) {
            Buffer::put(" (");
            Buffer::tab();
            Buffer::put(implode(";\n", $list), true);
            Buffer::untab();
            Buffer::put(")", false);
        } else {
            Buffer::put(" (" . implode("; ", $list) . ")", false);
        }
    }

    public function appendContents(Node $node): Node
    {
        if (!$this->hasBody) {
            throw new \LogicException("Procedure declarations do not accept any nested element");
        }

        return parent::appendContents($node);
    }
}
