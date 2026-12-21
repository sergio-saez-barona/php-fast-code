<?php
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