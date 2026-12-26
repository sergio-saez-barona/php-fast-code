<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Idml;

use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Idml\Traits\IdmlFlagsTrait;

class IdmlOperationMember extends IdmlModelItem
{
    use IdmlFlagsTrait;

    private string $comment = "";
    private string $returnType = "";
    private bool $returnIsReference = false;
    private ?IdmlCardinality $cardinality = null;
    private int $indentation;
    private string $tab = "";
    private array $parameters = [];
    private bool $multilineParams = false;

    public function __construct(string $name)
    {
        parent::__construct($name);
        $this->indentation = strlen($this->getName()) + 1;
    }

    /**
     * @param string $comment
     * @return IdmlOperationMember
     */
    public function setComment(string $comment): static
    {
        $this->comment = $comment;
        return $this;
    }

    public function addToParameters(IdmlParameter $parameter): void
    {
        $this->parameters[] = $parameter;
    }

    public function newParameter(string $name): IdmlParameter
    {
        $parameter = new IdmlParameter($name);
        $this->parameters[] = $parameter;

        return $parameter;
    }

    /**
     * @param int $indentation
     */
    public function setIndentation(int $indentation): void
    {
        $this->indentation = max($indentation, strlen($this->getName()) + 1);
    }

    /**
     * @param bool $multilineParams
     */
    public function setMultilineParams(bool $multilineParams): void
    {
        $this->multilineParams = $multilineParams;
    }

    /**
     * @param string $returnType
     * @param int $cardinality
     * @param bool $isReference
     */
    public function setReturnType(string $returnType, int $cardinality = IdmlCardinality::EXACTLY_ONE, bool $isReference = false): static
    {
        $this->returnType = $returnType;
        $this->cardinality = new IdmlCardinality($cardinality);
        $this->returnIsReference = $isReference;
        return $this;
    }

    public function dump(): void
    {
        if ($this->comment) {
            Buffer::put("# {$this->comment}");
        }
        $fill = str_repeat(" ", $this->indentation - strlen($this->getName()));
        $parameters = $this->getTextForParameters();

        Buffer::put("{$this->name}{$fill}({$parameters})", false);

        if ($this->returnType) {
            $cardinality = $this->cardinality->getValue();
            if ($cardinality) {
                $cardinality = " {$cardinality}";
            }

            $returnKind = ($this->returnIsReference) ? "->" : ":";

            Buffer::put(" {$returnKind} {$this->returnType}{$cardinality}", false);
        }

        $this->dumpFlags();
        $this->dumpExtensions();
    }

    /**
     * @return string
     */
    private function getTextForParameters(): string
    {
        $parameters_l = [];
        foreach ($this->parameters as $parameter) {
            /** @var IdmlParameter $parameter */
            $parameters_l[] = $parameter->toString();
        }

        $tab = (($this->multilineParams) ? "\n" . str_repeat(" ", $this->indentation + 1) : "");

        return implode(", " . $tab, $parameters_l);
    }

}