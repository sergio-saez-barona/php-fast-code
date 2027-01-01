<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Ada;

use Ssaezba\PhpFastCode\Core\Expression;

class AdaVarDecl extends AdaSentence
{
    private string $varname;
    private string $type;
    private Expression|string|null $value;
    private bool $isConstant;
    private bool $isAliased;

    public function __construct(string $varname, string $type = "", Expression|string|null $value = null, bool $isConstant = false, bool $isAliased = false)
    {
        parent::__construct("");

        $this->varname = $varname;
        $this->type = $type;
        $this->value = $value;
        $this->isConstant = $isConstant;
        $this->isAliased = $isAliased;
    }

    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }

    public function setValue(Expression|string|null $value): self
    {
        $this->value = $value;
        return $this;
    }

    public function setConstant(bool $isConstant = true): self
    {
        $this->isConstant = $isConstant;
        return $this;
    }

    public function setAliased(bool $isAliased = true): self
    {
        $this->isAliased = $isAliased;
        return $this;
    }

    public function dump(): void
    {
        if ($this->type == "") {
            throw new \LogicException("Variable '{$this->varname}' declaration has no type");
        }

        $aliased = $this->isAliased ? "aliased " : "";
        $constant = $this->isConstant ? "constant " : "";

        if (!is_null($this->value)) {
            $value = Expression::string($this->value);
            $this->setSentence("{$this->varname} : {$aliased}{$constant}{$this->type} := {$value}");
        } else {
            $this->setSentence("{$this->varname} : {$aliased}{$constant}{$this->type}");
        }

        parent::dump();
    }
}
