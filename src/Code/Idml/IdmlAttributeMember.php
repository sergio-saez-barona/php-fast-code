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

class IdmlAttributeMember extends IdmlModelItem
{
    use IdmlFlagsTrait;

    private string $type;
    private string $alias = "";
    private string $defaultValue = "";
    private ?IdmlCardinality $cardinality;

    public function __construct(string $name, string $type)
    {
        parent::__construct($name);

        $this->type = $type;
        $this->cardinality = new IdmlCardinality();
    }

    /**
     * @param int $cardinality
     * @return IdmlAttributeMember
     */
    public function setCardinality(int $cardinality): static
    {
        $this->cardinality = new IdmlCardinality($cardinality);
        return $this;
    }

    /**
     * @param string $reference
     * @param string $alias
     * @return IdmlAttributeMember
     */
    public function setAlias(string $reference, string $alias): static
    {
        $this->alias = "{$reference}.{$alias}";
        return $this;
    }

    /**
     * @param string $defaultValue
     * @return IdmlAttributeMember
     */
    public function setDefaultValue(string $defaultValue): static
    {
        $this->defaultValue = $defaultValue;
        return $this;
    }

    public function dump(): void
    {
        $cardinality = $this->cardinality->getValue();
        if ($cardinality) {
            $cardinality = " {$cardinality}";
        }

        Buffer::put("{$this->name} : {$this->type}{$cardinality}", false);
        if ($this->defaultValue) {
            if ($this->type == "EString") {
                Buffer::put(" = \"{$this->defaultValue}\"", false);
            } else {
                Buffer::put(" = {$this->defaultValue}", false);
            }
        }

        $this->dumpFlags(false);

        if ($this->alias) {
            Buffer::put(" alias {$this->alias}", false);
        }
        Buffer::emptyline();

        $this->dumpExtensions();
    }

}