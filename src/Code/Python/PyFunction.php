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

namespace Ssaezba\PhpFastCode\Python;

use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Facades\CodeFactory;

class PyFunction extends TextBlock
{
    private string $name;
    private array $parameters = [];
    protected array $decorators = [];

    /**
     * PyFunction constructor.
     * @param string $name
     */
    public function __construct(string $name)
    {
        parent::__construct();

        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $name
     * @param string $value
     * @return PyParameter
     */
    public function addParameter(string $name, string $value = ""): PyParameter
    {
        $parameter = new PyParameter($name, $value);
        $this->parameters[] = $parameter;
        
        return $parameter;
    }

    protected function putParameters(): void
    {
        $hasSelfParameter = true;
        if (count($this->decorators) > 0) {
            foreach ($this->decorators as $decorator) {
                if($decorator === "@staticmethod") {
                    $hasSelfParameter = false;
                    break;
                }
            }
        }

        if (!$hasSelfParameter && count($this->parameters) == 0)
            return;

        $list = [];
        if($hasSelfParameter) {
            $list[] = "self";
        }
        foreach ($this->parameters as $parameter) {
            $list[] = $parameter->toString();
        }
        Buffer::write(implode(", ", $list), false);
    }

     /**
     * @param string $decorator
     */
    public function addDecorator(string $decorator): void
    {
        $this->decorators[$decorator] = $decorator;
    }


    public function dump(): void
    {
        if (count($this->decorators) > 0) {
            foreach ($this->decorators as $decorator) {
                Buffer::put($decorator);
            }
        }

        // Method name and parameters
        Buffer::put("def {$this->name}(", false);
        $this->putParameters();
        Buffer::write("):");

        Buffer::tab();

        parent::dump();

        Buffer::untab();
    }
}