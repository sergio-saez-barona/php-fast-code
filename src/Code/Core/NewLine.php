<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 21/07/18
 * Time: 0:25
 */

namespace Ssaezba\PhpFastCode\Core;

use Ssaezba\PhpFastCode\Facades\Buffer;

class NewLine extends Text
{
    public function dump(): void
    {
        Buffer::emptyline();
    }
}