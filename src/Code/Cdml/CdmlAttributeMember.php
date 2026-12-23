<?php


namespace Ssaezba\PhpFastCode\Cdml;

use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Cdml\Traits\CdmlFlagsTrait;

class CdmlAttributeMember extends CdmlModelItem
{
    use CdmlFlagsTrait;

    private string $type;
    private string $alias = "";
    private string $defaultValue = "";
    private ?CdmlCardinality $cardinality;

    public function __construct(string $name, string $type)
    {
        parent::__construct($name);

        $this->type = $type;
        $this->cardinality = new CdmlCardinality();
    }

    /**
     * @param int $cardinality
     * @return CdmlAttributeMember
     */
    public function setCardinality(int $cardinality): static
    {
        $this->cardinality = new CdmlCardinality($cardinality);
        return $this;
    }

    /**
     * @param string $reference
     * @param string $alias
     * @return CdmlAttributeMember
     */
    public function setAlias(string $reference, string $alias): static
    {
        $this->alias = "{$reference}.{$alias}";
        return $this;
    }

    /**
     * @param string $defaultValue
     * @return CdmlAttributeMember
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