<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 16:54
 */

namespace ItiCps\Support\Code\Cpp;

use ItiCps\Support\Code\C\CNode;

class CppNode extends CNode
{
    /**
     * PhpNode constructor.
     */
    public function __construct()
    {
        parent::__construct();

        // Prioritizes Php classes over common ones
        array_unshift($this->namespaces, [__NAMESPACE__, "Cpp"]);
    }

}