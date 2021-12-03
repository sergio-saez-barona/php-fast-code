<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:34
 */

namespace ItiCps\Code\Java;

use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

class JavaEnum extends TextBlock
{

    private $name = "";
    private $values = [];

    /**
     * JavaEnum constructor.
     * @param string $name
     */
    public function __construct($name)
    {
        parent::__construct();

        $this->name = $name;
    }


    /**
     * @param string $value
     * @return JavaEnum
     */
    public function addValue($value)
    {
        $this->values[$value] = $value;

        return $this;
    }


    public function dump()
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
