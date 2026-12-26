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
 * Time: 17:34
 */

namespace Ssaezba\PhpFastCode\Php;


use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;

class PhpEnum extends TextBlock
{
    public const Integer = "int";
    public const String = "string";

    private string $name = "";
    private string $scalarType = "";
    /**
     * For Traits
     * @var string[]
     */
    private array $uses = [];

    /**
     * For Cases
     * @var string[]
     */
    private array $cases = [];

    /**
     * PhpClass constructor.
     * @param string $name
     * @param string $scalarType
     */
    public function __construct(string $name, string $scalarType = "")
    {
        parent::__construct();

        $this->name = $name;
        $this->scalarType = $scalarType;

        $prolog = $this->addTextBlock()->as("prolog");
        $prolog->getFooter()->addNewLine();
        $prolog->setConditionalFooter(true);

        $constants = $this->addTextBlock()->as("constants");
        $constants->getFooter()->addNewLine();
        $constants->setConditionalFooter(true);

        $methods = $this->addTextBlock()->as("methods");
        $methods->addTextBlock()->as("public");
        $methods->addTextBlock()->as("protected");
        $methods->addTextBlock()->as("private");
    }

    public function setScalarType(string $scalarType): PhpEnum
    {
        $this->scalarType = $scalarType;
        return $this;
    }

    /**
     * @param string $trait
     * @return static
     */
    public function addUse(string $trait): static
    {
        $this->uses[$trait] = $trait;
        return $this;
    }

    /**
     * @param string $case
     * @param string $value
     * @return static
     */
    public function addCase(string $case, string $value = ""): static
    {
        $this->cases[$case] = $value;
        return $this;
    }

    public function dump(): void
    {
        Buffer::put("enum {$this->name}", false);
        if (!empty($this->scalarType)) {
            Buffer::put(": {$this->scalarType}", false);
        }
        Buffer::emptyline(); // newline after class declaration
        Buffer::put("{");
        Buffer::tab();

        if (!empty($this->uses)) {
            foreach ($this->uses as $trait) {
                Buffer::put("use {$trait};");
            }
            Buffer::emptyline();
        }

        if (!empty($this->cases)) {
            foreach ($this->cases as $case => $value) {
                $valueStr = match ($this->scalarType) {
                    self::Integer => " = $value",
                    self::String => " = '$value'",
                    default => "",
                };

                Buffer::put("case {$case}{$valueStr};");
            }
            Buffer::emptyline();
        }

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }
}