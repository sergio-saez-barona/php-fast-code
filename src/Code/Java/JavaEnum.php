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
 * Time: 17:34
 */

namespace Ssaezba\PhpFastCode\Java;

use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;

class JavaEnum extends TextBlock
{

    private string $name = "";
    private array $values = [];

    /**
     * JavaEnum constructor.
     * @param string $name
     */
    public function __construct(string $name)
    {
        parent::__construct();

        $this->name = $name;
    }


    /**
     * @param string $value
     */
    public function addValue(string $value): void
    {
        $this->values[$value] = $value;
    }


    public function dump(): void
    {
        Buffer::put("enum {$this->name} {");
        Buffer::tab();

        $len = count($this->values);
        foreach ($this->values as $value) {
            Buffer::put($value, false);
            if($len > 1) {
                Buffer::put(",");
            }
            else {
                Buffer::put(";");
            }
            $len--;
        }

        if(count($this->values) > 0) {
            Buffer::emptyline();
        }

        parent::dump();

        Buffer::untab();
        Buffer::put("}");
    }
}
