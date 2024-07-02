<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 21/07/18
 * Time: 0:25
 */

namespace ItiCps\Code\Core;

use ItiCps\Code\Facades\Buffer;

class NewLine extends Text
{
    public function dump(): void
    {
        Buffer::emptyline();
    }
}