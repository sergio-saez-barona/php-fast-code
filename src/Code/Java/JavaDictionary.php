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

namespace Ssaezba\PhpFastCode\Java;

use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

class JavaDictionary extends Text
{
    protected string $name;
    protected string $type;
    protected string $prefix;
    protected array $values = [];

    /**
     * JavaDictionary constructor.
     * @param string $name
     * @param string $type
     * @param string $prefix
     */
    public function __construct(string $name, string $type = "", string $prefix = "")
    {
        $this->name = $name;
        $this->type = $type;
        $this->prefix = $prefix;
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
     * @return string
     */
    public function getPrefix(): string
    {
        return $this->prefix;
    }

    /**
     * @param string $type
     * @return JavaDictionary
     */
    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

     /**
     * @param string $prefix
     * @return JavaDictionary
     */
    public function setPrefix(string $prefix): static
    {
        $this->prefix = $prefix;

        return $this;
    }

     /**
     * @param string $value
     * @return JavaDictionary
     */
    public function addValue($value)
    {
        $this->values[] = $value;
    }

    public function dump(): void
    {
        if ($this->type == "") {
            throw new \Exception("Dictionary '{$this->name}' declaration has no type");
        }

        if($this->prefix != "") {
            Buffer::put("{$this->prefix} ", false);
        }

        Buffer::put("{$this->type} {$this->name} = new {$this->type}() {{");
        Buffer::tab();

        foreach ($this->values as $value) {
            $implodedValue = $value;
            if(is_array($value)) {
                $implodedValue = implode(", ", $value);
            }
            
            Buffer::put("put({$implodedValue});");
        }

        Buffer::untab();
        Buffer::put("}};");
    }
}