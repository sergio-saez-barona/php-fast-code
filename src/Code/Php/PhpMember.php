<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:57
 */

namespace ItiCps\Code\Php;


use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\Text;
use ItiCps\Code\Facades\Buffer;

class PhpMember extends Text
{
    use VisibilityTrait;

    private string $name;
    private string $type;
    private Expression|string|null $value;
    private bool $isString;

    public function __construct(string $name, string $type = "", Expression|string|null $value = null, bool $isString = false)
    {
        $this->name = $name;
        $this->type = $type;
        $this->value = $value;
        $this->isString = $isString;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setType(string $type): static
    {
        $this->type = $type;
        return $this;
    }

    public function setValue(Expression|string $value, bool $isString = false): static
    {
        $this->value = $value;
        $this->isString = $isString;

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
        if (!is_null($this->value)) {
            $value = Expression::string($this->value);
            if (($this->isString || $this->type == "string")) {
                $value = trim($this->value, '"');
                Buffer::put(" = '{$value}'", false);
            } else {
                Buffer::put(" = {$value}", false);
            }
        }

        Buffer::put(";");
    }

}