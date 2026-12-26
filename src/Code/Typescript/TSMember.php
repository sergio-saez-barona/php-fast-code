<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Typescript;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\AppSupport\Support\Facades\Log;

class TSMember extends Text
{
    private string $prefix = "";
    private string $name;
    private string $type;
    private Expression|string  $value;
    private string $comment;

    /**
     * TSVarDecl constructor.
     * @param string $name
     * @param string $type
     * @param Expression|string $value
     * @param string $comment
     */
    public function __construct(string $name, string $type = "", Expression|string $value = "", string $comment = "")
    {
        $this->name = $name;
        $this->type = $type;
        $this->value = $value;
        $this->comment = $comment;
    }

    /**
     * @param string $type
     * @return TSMember
     */
    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @param Expression|string $value
     * @return TSMember
     */
    public function setValue(Expression|string $value): static
    {
        $this->value = $value;

        return $this;
    }

    /**
     * @param string $prefix
     * @return TSMember
     */
    public function setPrefix(string $prefix): static
    {
        $this->prefix = $prefix;
        return $this;
    }

    public function dump(): void
    {
        if ($this->type == "") {
            Log::critical("Variable '{$this->name}' declaration has no type");
        }

        if ($this->prefix) {
            Buffer::put("{$this->prefix} ", false);
        }

        Buffer::put("{$this->name}: {$this->type}", false);

        $value = Expression::string($this->value);
        if (!empty($value)) {
           Buffer::put(" = {$value}", false);
        }

        $commentStr = (!empty($this->comment)) ? " // {$this->comment}" : "";
        Buffer::put(";{$commentStr}");
    }

}