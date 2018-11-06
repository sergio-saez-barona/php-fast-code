<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 19/10/17
 * Time: 10:00
 */

namespace ItiCps\Support\Code\C;


use ItiCps\Support\Code\Block;

class CBlock extends Block
{
    /**
     * CBlock constructor.
     */
    public function __construct()
    {
        parent::__construct();

        // Prioritizes C classes over common ones
        array_unshift($this->namespaces, [__NAMESPACE__, "C"]);
    }
}