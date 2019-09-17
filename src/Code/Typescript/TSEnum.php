<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 6/10/17
 * Time: 13:40
 */

namespace ItiCps\Support\Code\Typescript;


class TSEnum extends TSNamedElement
{
    private $literals = [];

    public function addLiteral($name, $label)
    {
        $this->literals[$name] = $label;
    }

    public function dump()
    {
        $this->put("export enum {$this->getName()} {");

        $this->tab();
        foreach ($this->literals as $name => $label) {
            $this->put("$name = '$label',");
        }
        $this->untab();

        $this->put("}");
    }

}