<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 19/10/17
 * Time: 10:27
 */

namespace Ssaezba\PhpFastCode\Core;

use Ssaezba\PhpFastCode\Facades\Buffer;

class Untab extends Text
{
    public function dump(): void
    {
        Buffer::untab();
    }

}