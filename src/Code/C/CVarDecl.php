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
 * Time: 17:10
 */

namespace Ssaezba\PhpFastCode\C;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\AppSupport\Support\Facades\Log;

class CVarDecl extends CSentence
{
    private string $name;
    private string $type;
    private ?string $value;

    /**
     * CVarDecl constructor.
     * @param string $name
     * @param string $type
     * @param string|null $value
     */
    public function __construct(string $name, string $type = "", ?string $value = null)
    {
        parent::__construct("");

        $this->name = $name;
        $this->type = $type;
        $this->value = $value;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @param string $type
     * @return CVarDecl
     */
    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @param string $value
     * @return CVarDecl
     */
    public function setValue(string $value): static
    {
        $this->value = $value;

        return $this;
    }

    public function dump(): void
    {
        if ($this->type == "") {
            Log::critical("Variable '{$this->name}' declaration has no type");
        }

        if (!is_null($this->value)) {
            $value = Expression::string($this->value);
            $this->setSentence("{$this->type} {$this->name} = {$value}");
        } else {
            $this->setSentence("{$this->type} {$this->name}");
        }

        parent::dump();
    }

}