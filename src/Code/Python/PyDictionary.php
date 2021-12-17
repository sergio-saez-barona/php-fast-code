<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:10
 */

namespace ItiCps\Code\Python;

use ItiCps\Code\Core\Text;
use ItiCps\Code\Facades\Buffer;

class PyDictionary extends Text
{
    protected $name = "";
    protected $values = [];

    /**
     * PyDictionary constructor.
     * @param string $name
     */
    public function __construct($name)
    {
        parent::__construct();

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
     * @return PyDictionary
     */
    public function addValue($value): PyDictionary
    {
        $this->values[] = $value;

        return $this;
    }

    public function dump()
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