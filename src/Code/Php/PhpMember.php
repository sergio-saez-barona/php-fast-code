<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:57
 */

namespace ItiCps\Code\Php;


use ItiCps\Code\Core\Expression;
use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\Core\Text;

class PhpMember extends Text
{
    use VisibilityTrait;

    private string $name;
    private string $type;
    private Expression|string $value;

    public function __construct(string $name, string $type = "", Expression|string $value = "")
    {
        $this->name = $name;
        $this->type = $type;
        $this->value = $value;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setValue(Expression|string $value): static
    {
        $this->value = $value;
        return $this;
    }

    public function dump(): void
    {
        // Visibility, if any
        if (!empty($this->getVisibility())) {
            Buffer::put("{$this->getVisibility()} ", false);
        }

        // Type, if any
        if (!empty($this->type)) {
            Buffer::put("{$this->type} ", false);
        }

        // Member name
        Buffer::put("\${$this->name}", false);

        // Default value, if any
        $value = Expression::string($this->value);
        if ($this->value !== "") {
            if ($this->type == "string") {
                $value = trim($value, "\"'");
                Buffer::put(" = '{$value}'", false);
            } else {
                Buffer::put(" = {$value}", false);
            }
        }

        Buffer::put(";");
    }

}