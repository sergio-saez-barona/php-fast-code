<?php


namespace Ssaezba\PhpFastCode\Cdml;

use Ssaezba\PhpFastCode\Core\Text;use Ssaezba\PhpFastCode\Facades\Buffer;use Ssaezba\PhpFastCode\Cdml\Traits\CdmlExtensionsTrait;

class CdmlTypeLangSpec extends Text
{
    use CdmlExtensionsTrait;

    private string $lang;
    private string $nativeType;
    private string $requires = "";
    private bool $aliased = false;
    private bool $reference = false;

    /**
     * CdmlTypeLangSpec constructor.
     * @param string $lang
     * @param string $nativeType
     */
    public function __construct(string $lang, string $nativeType)
    {
        $this->lang = $lang;
        $this->nativeType = $nativeType;
    }

    /**
     * @param bool $aliased
     * @return CdmlTypeLangSpec
     */
    public function setAliased(bool $aliased): static
    {
        $this->aliased = $aliased;

        return $this;
    }

    /**
     * @param bool $reference
     * @return CdmlTypeLangSpec
     */
    public function setReference(bool $reference): static
    {
        $this->reference = $reference;

        return $this;
    }

    /**
     * @param string $requires
     * @return CdmlTypeLangSpec
     */
    public function setRequires(string $requires): static
    {
        $this->requires = $requires;

        return $this;
    }

    public function dump(): void
    {
        $flags = "";

        if ($this->aliased) {
            $flags .= " is aliased";
        } elseif ($this->reference) {
            $flags .= " is reference";
        }

        if ($this->requires) {
            $flags .= " requires \"{$this->requires}\"";
        }

        Buffer::put("in {$this->lang} as {$this->nativeType}{$flags}");

        $this->dumpExtensions();
    }

}