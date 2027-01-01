<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\C;

use Ssaezba\PhpFastCode\Core\Node;
use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Facades\CodeFactory;
use Ssaezba\PhpFastCode\C\CParameter;
use Ssaezba\AppSupport\Support\Facades\Log;

class CFunction extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to function body (only in function definition)"
    ];

    protected $name;
    protected $hasBody = false;
    protected $parameters = [];
    protected $return = "void";

    /**
     * CFunction constructor.
     * @param string $name
     * @param bool $functionDefinition
     */
    public function __construct(string $name, bool $functionDefinition = false)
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
     * @return CParameter
     */
    public function addParameter(string $name, string $type = ""): CParameter
    {
        $parameter = new CParameter($name, $type);
        $this->parameters[] = $parameter;

        return $parameter;
    }

    public function dump(): void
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
    protected function putParameters(bool $multiline = true): void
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
     */
    public function appendContents(Node $node): Node
    {
        if (!$this->hasBody) {
            Log::critical("Function declarations do not accept any nested element");
        }

        return parent::appendContents($node);
    }

}
