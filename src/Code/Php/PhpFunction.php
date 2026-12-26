<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 18:18
 */

namespace Ssaezba\PhpFastCode\Php;

use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Facades\CodeFactory;

class PhpFunction extends TextBlock
{
    private string $name;
    protected bool $hasBody = false;
    private array $parameters = [];
    private string $return = "";

    /**
     * PhpFunction constructor.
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
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $return
     * @return static
     */
    public function setReturn(string $return): static
    {
        $this->return = $return;
        return $this;
    }

    /**
     * @param string $name
     * @param string $type
     * @param string|null $value
     * @param bool $isString
     * @return PhpParameter
     */
    public function addParameter(string $name, string $type = "", ?string $value = null, bool $isString = false): PhpParameter
    {
        $parameter = new PhpParameter($name, $type, $value, $isString);
        $this->parameters[] = $parameter;

        return $parameter;
    }

    protected function putParameters(): void
    {
        if (count($this->parameters) == 0)
            return;

        $list = [];
        foreach ($this->parameters as $parameter) {
            $list[] = $parameter->toString();
        }
        Buffer::write(implode(", ", $list), false);
    }

    public function dump(): void
    {
        // Method name and parameters
        Buffer::put("function {$this->name}(", false);
        $this->putParameters();
        Buffer::write(")", false);

        // Return name, if any
        if ($this->return != "") {
            Buffer::put(": {$this->return}", false);
        } else if ($this->name != "__construct") {
            // Constructors does not return void
            Buffer::put(": void", false);
        }

        if ($this->hasBody) {
            Buffer::emptyline();
            Buffer::put("{");
            Buffer::tab();

            parent::dump();

            Buffer::untab();
            Buffer::put("}");
            Buffer::emptyline();
        } else {
            Buffer::put(";");
        }
    }
}