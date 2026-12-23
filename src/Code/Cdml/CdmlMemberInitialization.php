<?php

namespace Ssaezba\PhpFastCode\Cdml;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\AppSupport\Support\Facades\Log;

abstract class CdmlMemberInitialization extends CdmlNamedItem
{
    protected CdmlInitializationValue $value;
    protected bool $firstLevel;
    private array $allowedClasses = [];

    public function __construct(string $name, bool $firstLevel = true)
    {
        parent::__construct($name);

        $this->firstLevel = $firstLevel;
    }

    /**
     * @param CdmlInitializationValue $value
     * @return CdmlMemberInitialization
     */
    public function setValue(CdmlInitializationValue $value): static
    {
        $this->checkValue($value);

        $this->value = $value;
        return $this;
    }

    /**
     * @param bool $firstLevel
     * @return CdmlMemberInitialization
     */
    public function setFirstLevel(bool $firstLevel): static
    {
        $this->firstLevel = $firstLevel;
        return $this;
    }

    private function checkValue(CdmlInitializationValue $value): void
    {
        if (count($this->allowedClasses) > 0) {
            $allowed = false;
            foreach ($this->allowedClasses as $className) {
                if (is_a($value, $className)) {
                    $allowed = true;
                    break;
                }
            }

            if (!$allowed) {
                $current = $value->getNodeClassName();
                $container = $this->getNodeClassName();
                Log::critical("Values of type '{$current}' are not allowed in '{$container}' initializations");
            }
        }
    }

    public function dump(): void
    {
        $symbol = $this->getAssignText();

        Buffer::put("{$this->name} {$symbol} ", false);

        // CdmlInitizalitatioValue does not add newline
        $this->value->dump();

        if ($this->firstLevel) {
            // Add a newline only if this initialization is not embedded anywhere
            Buffer::emptyline();
        }
    }

    protected function allow(...$classes): void
    {
        $this->allowedClasses = $classes;
    }

    abstract function getAssignText() : string;
}