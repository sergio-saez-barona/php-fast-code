<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Idml;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\AppSupport\Support\Facades\Log;

abstract class IdmlMemberInitialization extends IdmlNamedItem
{
    protected IdmlInitializationValue $value;
    protected bool $firstLevel;
    private array $allowedClasses = [];

    public function __construct(string $name, bool $firstLevel = true)
    {
        parent::__construct($name);

        $this->firstLevel = $firstLevel;
    }

    /**
     * @param IdmlInitializationValue $value
     * @return IdmlMemberInitialization
     */
    public function setValue(IdmlInitializationValue $value): static
    {
        $this->checkValue($value);

        $this->value = $value;
        return $this;
    }

    /**
     * @param bool $firstLevel
     * @return IdmlMemberInitialization
     */
    public function setFirstLevel(bool $firstLevel): static
    {
        $this->firstLevel = $firstLevel;
        return $this;
    }

    private function checkValue(IdmlInitializationValue $value): void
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

        // IdmlInitizalitatioValue does not add newline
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