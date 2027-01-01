<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 19/10/17
 * Time: 10:26
 */

namespace Ssaezba\PhpFastCode\Core;

use Ssaezba\PhpFastCode\Facades\Buffer;

class Tab extends Text
{
    public function dump(): void
    {
        Buffer::tab();
    }
}