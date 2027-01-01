<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Cpp;

use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Facades\CodeFactory;
use Ssaezba\PhpFastCode\C\CFunction;
use Ssaezba\PhpFastCode\C\CParameter;

class CppMethod extends CFunction
{
    public static array $sections = [
        "<default>" => "Adds stuff to method body (only in method definition)"
    ];

    private string $suffix = "";

    /**
     * CFunction constructor.
     * @param string $name
     * @param bool $functionDefinition
     */
    public function __construct(string $name, bool $functionDefinition = false)
    {
        parent::__construct($name, $functionDefinition);
    }

    /**
     * @param string $suffix
     * @return CFunction
     */
    public function setSuffix(string $suffix): CFunction
    {
        $this->suffix = $suffix;

        return $this;
    }

    public function addParameter(string $name, string $type = "", ?string $defaultValue = null, bool $isString = false): CParameter
    {
        $parameter = new CppParameter($name, $type, $defaultValue, $isString);
        $this->parameters[] = $parameter;

        return $parameter;
    }

    /**
     * @param bool $multiline
     */
    protected function putParameters(bool $multiline = true): void
    {
        if (empty($this->parameters)) {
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

    public function dump(): void
    {
        if ($this->return) {
            $signature = "{$this->return} {$this->name} (";
        } else {
            $signature = "{$this->name} (";
        }

        Buffer::put($signature, (count($this->parameters) > 0 && $this->hasBody));

        $this->putParameters($this->hasBody);
        if ($this->suffix) {
            Buffer::put(") {$this->suffix}", false);
        } else {
            Buffer::put(")", false);
        }

        if ($this->hasBody) {
            Buffer::put(" {");
            Buffer::tab();

            TextBlock::dump();

            Buffer::untab();
            Buffer::put("} /* end {$this->name} */");
            Buffer::emptyline();
        } else {
            Buffer::put(";");
        }
    }
}
