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