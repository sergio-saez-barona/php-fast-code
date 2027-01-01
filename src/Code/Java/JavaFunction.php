<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Java;

use Ssaezba\PhpFastCode\Core\Node;
use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Facades\CodeFactory;
use Ssaezba\PhpFastCode\C\CParameter;

class JavaFunction extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to function body (only in function definition)"
    ];

    protected string $name;
    protected bool $hasBody = false;
    protected array $parameters = [];
    protected string $return = "void";
    protected string $suffix = "";
    protected array $annotations = [];

    /**
     * JavaFunction constructor.
     * @param string $name
     * @param bool $functionDefinition
     */
    public function __construct(string $name, bool $functionDefinition = true)
    {
        parent::__construct();

        $this->name = $name;
        $this->hasBody = $functionDefinition;
    }

    /**
     * @param string $return
     * @return JavaFunction
     */
    public function setReturn(string $return): static
    {
        $this->return = $return;

        return $this;
    }

    /**
     * @param string $suffix
     * @return JavaFunction
     */
    public function setSuffix(string $suffix): static
    {
        $this->suffix = $suffix;

        return $this;
    }

    /**
     * @param string $name
     * @param string $type
     * @return CParameter
     */
    public function addParameter(string $name, string $type = ""): CParameter
    {
        $parameter = new CParameter($name, $type);
        $this->parameters[] = $parameter;

        return $parameter;
    }

    /**
     * @param string $annotation
     * @return JavaFunction
     */
    public function addAnnotation(string $annotation): static
    {
        $this->annotations[$annotation] = $annotation;
        return $this;
    }

    public function dump(): void
    {
        if (count($this->annotations) > 0) {
            foreach ($this->annotations as $annotation) {
                Buffer::put($annotation);
            }
        }

        Buffer::put("{$this->return} {$this->name} (", (count($this->parameters) > 0 && $this->hasBody));
        $this->putParameters($this->hasBody);

        if($this->suffix != "") {
            Buffer::put(") {$this->suffix}", false);
        }
        else {
            Buffer::put(")", false);
        }

        if ($this->hasBody) {
            Buffer::put(" {");
            Buffer::tab();

            parent::dump();

            Buffer::untab();
            Buffer::put("} /* end {$this->name} */");
        } else {
            Buffer::put(";");
        }
    }

    /**
     * @param bool $multiline
     */
    protected function putParameters(bool $multiline = true): void
    {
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
