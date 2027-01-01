<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Idml;

class IdmlObjectList extends IdmlAttributeList
{
    public function __construct()
    {
        parent::__construct();

        $this->allow(IdmlObjectValue::class);
    }
}