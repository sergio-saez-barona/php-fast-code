<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:29
 */

namespace ItiCps\Support\Code\C;


use ItiCps\Support\Code\File;

class CFile extends File
{
    public function __construct($filename, $namespace="")
    {
        parent::__construct($filename);

        // Prioritizes C classes over common ones
        array_unshift($this->namespaces, [__NAMESPACE__, "C"]);
    }
}