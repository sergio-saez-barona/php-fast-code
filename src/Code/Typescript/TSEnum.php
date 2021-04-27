<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 6/10/17
 * Time: 13:40
 */

namespace ItiCps\Code\Typescript;

use ItiCps\Code\Facades\Buffer;

class TSEnum extends TSNamedElement
{
    private $literals = [];

    public function addLiteral($name, $label)
    {
        $this->literals[$name] = $label;
    }

    public function dump()
    {
        Buffer::put("export enum {$this->getName()} {");

        Buffer::tab();
        foreach ($this->literals as $name => $label) {
            Buffer::put("$name = '$label',");
        }
        Buffer::untab();

        Buffer::put("}");
    }

}