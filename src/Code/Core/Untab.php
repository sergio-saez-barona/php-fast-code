<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 19/10/17
 * Time: 10:27
 */

namespace ItiCps\Code\Core;

use ItiCps\Code\Facades\Buffer;

class Untab extends Text
{
    public function dump(): void
    {
        Buffer::untab();
    }

}