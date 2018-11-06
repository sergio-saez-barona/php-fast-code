<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 13/10/17
 * Time: 13:16
 */

namespace ItiCps\Support\Code\Typescript;


use ItiCps\Support\Code\Block;

class TSBlock extends Block
{
    /**
     * TSBlock constructor.
     */
    public function __construct()
    {
        parent::__construct();

        // Prioritizes Typescript classes over common ones
        array_unshift($this->namespaces, [__NAMESPACE__, "TS"]);

        self::$buffer->setTabSize(2);
    }
}