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

namespace Ssaezba\PhpFastCode\Python;

use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

class PyDictionary extends Text
{
    protected string $name = "";
    protected array $values = [];

    /**
     * PyDictionary constructor.
     * @param string $name
     */
    public function __construct(string $name)
    {
        $this->name = $name;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

     /**
     * @param string $value
     */
    public function addValue($value): static
    {
        $this->values[] = $value;
    }

    public function dump(): void
    {
        Buffer::put("{$this->name} = {");
        Buffer::tab();

        $len = count($this->values);
        foreach ($this->values as $value) {
            $implodedValue = $value;
            if(is_array($value)) {
                $implodedValue = implode(": ", $value);
            }
            
            Buffer::put($implodedValue, false);
            if($len > 1) {
                Buffer::put(",");
            }
            else {
                Buffer::put("");
            }
            $len--;
        }

        Buffer::untab();
        Buffer::put("}");
    }
}