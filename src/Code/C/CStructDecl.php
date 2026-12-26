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

use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\AppSupport\Support\Facades\Log;

class CStructDecl extends Text
{
    protected string $name = "";
    protected string $type = "";
    protected array $values = [];

    /**
     * CStructDecl constructor.
     * @param string $name
     * @param string $type
     */
    public function __construct(string $name, string $type = "")
    {
        $this->name = $name;
        $this->type = $type;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @param string $type
     * @return CStructDecl
     */
    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

     /**
     * @param string $value
     */
    public function addValue($value): void
    {
        $this->values[] = $value;
    }

    public function dump(): void
    {
        if ($this->type == "") {
            Log::critical("Struct '{$this->name}' declaration has no type");
        }

        Buffer::put("{$this->type} {$this->name} = {");
        Buffer::tab();

        $len = count($this->values);
        foreach ($this->values as $value) {
            $implodedValue = $value;
            if(is_array($value)) {
                $implodedValue = implode(", ", $value);
            }
            
            Buffer::put("{ {$implodedValue} }", false);
            if($len > 1) {
                Buffer::put(",");
            }
            else {
                Buffer::put("");
            }
            $len--;
        }

        Buffer::untab();
        Buffer::put("};");
    }
}