<?php

namespace ItiCps\Code\Typescript;

use ItiCps\Code\Core\Node;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\Facades\CodeFactory;
use ItiCps\Code\C\CParameter;

class TSMethod extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to function body (only in function definition)"
    ];

    protected string $name;
    protected array $parameters = [];
    protected string $return = "void";
    protected string $prefix = "";

    /**
     * TSMethod constructor.
     * @param string $name
     */
    public function __construct(string $name)
    {
        parent::__construct();

        $this->name = $name;
    }

    /**
     * @param string $return
     * @return TSMethod
     */
    public function setReturn(string $return): static
    {
        $this->return = $return;

        return $this;
    }

       /**
     * @param string $prefix
     * @return TSMethod
     */
    public function setPrefix(string $prefix): static
    {
        $this->prefix = $prefix;

        return $this;
    }

    /**
     * @param string $name
     * @param string $type
     * @return TSParameter
     */
    public function addParameter(string $name, string $type): TSParameter
    {
        $parameter = new TSParameter($name, $type);
        $this->parameters[] = $parameter;

        return $parameter;
    }

    public function dump(): void
    {
        if($this->prefix) {
            $prefixStr = "{$this->prefix} ";
        }
        else {
            $prefixStr = "";
        }
        Buffer::put("{$prefixStr}{$this->name} (", false);

        $this->putParameters(false);
        if($this->return) {
            $returnStr = ": {$this->return}";
        }
        else {
            $returnStr = "";
        }
        Buffer::put("){$returnStr} {");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
        Buffer::emptyline();
    }

    /**
     * @param bool $multiline
     */
    protected function putParameters(bool $multiline = true): void
    {
        if (count($this->parameters) == 0) {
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
}
