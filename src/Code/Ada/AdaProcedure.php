<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Ada;

use Ssaezba\PhpFastCode\Core\Node;
use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Facades\CodeFactory;

class AdaProcedure extends TextBlock
{
    public static array $sections = [
        "<default>" => "Adds stuff to procedure body (only in procedure definition)"
    ];

    protected string $name;
    protected bool $hasBody;
    protected bool $isSeparate = false;
    protected bool $isOverriding = false;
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

    public function addParameter(string $name, string $type = "", string $mode = "", ?string $defaultValue = null, bool $isString = false): AdaParameter
    {
        $parameter = new AdaParameter($name, $type, $mode, $defaultValue, $isString);
        $this->parameters[] = $parameter;

        return $parameter;
    }

    public function setSeparate(bool $isSeparate = true): self
    {
        $this->isSeparate = $isSeparate;
        return $this;
    }

    public function setOverriding(bool $isOverriding = true): self
    {
        $this->isOverriding = $isOverriding;
        return $this;
    }

    public function dump(): void
    {

        if ($this->isOverriding) {
            Buffer::put("overriding");
        }
        Buffer::put("procedure {$this->name}", false);
        $this->putParameters();

        if ($this->isSeparate) {
            Buffer::put(" is separate;");
            Buffer::emptyline();
        } elseif ($this->hasBody) {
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
