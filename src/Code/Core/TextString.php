<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 8/01/19
 * Time: 11:58
 */

namespace Ssaezba\PhpFastCode\Core;

use Ssaezba\PhpFastCode\Facades\Buffer;

class TextString extends Text
{
    private string $text;

    public function __construct($text)
    {
        $this->text = $text;
    }

    public function dump(): void
    {
        Buffer::put($this->text);
    }

}