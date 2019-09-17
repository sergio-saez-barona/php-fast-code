<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:29
 */

namespace ItiCps\Support\Code\Php;


use ItiCps\Support\Code\C\CFile;

class PhpFile extends CFile
{
    public function __construct($filename, $namespace="")
    {
        global $VARS, $FLAGS;

        parent::__construct($filename);

        // Prioritizes Php classes over common ones
        array_unshift($this->namespaces, [__NAMESPACE__, "Php"]);

        $this->add("<?php");
        $this->addNewLine();

        if ($FLAGS["use-package-ns"]) {
            if ($namespace) {
                $this->add("namespace {$VARS['ROOT-NS']}\\{$namespace};");
            } else {
                $this->add("namespace {$VARS['ROOT-NS']};");
            }
            $this->addNewLine();
        }
    }
}