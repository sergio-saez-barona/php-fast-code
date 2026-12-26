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

namespace Ssaezba\PhpFastCode\Typescript;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\AppSupport\Support\Facades\Log;

class TSVarDecl extends TSSentence
{
    private string $prefix = "let";
    private string $name;
    private string $type;
    private Expression|string  $value;

    /**
     * TSVarDecl constructor.
     * @param string $name
     * @param string $type
     * @param Expression|string $value
     * @param string $comment
     */
    public function __construct(string $name, string $type = "", Expression|string $value = "", string $comment = "")
    {
        parent::__construct("", $comment);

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

    public function setPrefix(string $prefix): TSVarDecl
    {
        $this->prefix = $prefix;
        return $this;
    }

    /**
     * @param string $type
     * @return TSVarDecl
     */
    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @param mixed $value
     * @return TSVarDecl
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

        if (!empty($this->prefix)) {
            Buffer::put("{$this->prefix} ", false);
        }
        $value = Expression::string($this->value);
        if (!empty($value)) {
            $this->setSentence("{$this->name}: {$this->type} = {$value}");
        } else {
            $this->setSentence("{$this->name}: {$this->type}");
        }

        parent::dump();
    }

}