<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:10
 */

namespace ItiCps\Code\Php;

use ItiCps\Code\C\CStructDecl;
use ItiCps\Code\Core\Text;
use ItiCps\Code\Facades\Buffer;

class PhpStructDecl extends CStructDecl
{
    /**
     * PhpStructDecl constructor.
     * @param string $varname
     * @param string $type
     */
    public function __construct(string $varname, $type = "")
    {
        parent::__construct($varname, $type);
    }

    /**
     * @throws \Exception
     */
    public function dump()
    {
        if ($this->type == "") {
            throw new \Exception("Struct '{$this->varname}' declaration has no type");
        }

        Buffer::put("{$this->type} {$this->varname} = [");
        Buffer::tab();

        $len = count($this->values);
        foreach ($this->values as $value) {
            $implodedValue = $value;
            if(is_array($value)) {
                $implodedValue = implode(", ", $value);
            }
            
            Buffer::put("{$implodedValue}", false);
            if($len > 1) {
                Buffer::put(",");
            }
            else {
                Buffer::put("");
            }
            $len--;
        }

        Buffer::untab();
        Buffer::put("];");
    }
}