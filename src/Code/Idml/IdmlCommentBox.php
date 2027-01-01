<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Idml;


use Ssaezba\PhpFastCode\Facades\Buffer;

class IdmlCommentBox extends IdmlCommentBlock
{
    private $length;

    public function __construct(string $line = "", int $length = 40)
    {
        parent::__construct($line);
        $this->length = $length;
    }

    public function dump(): void
    {
        Buffer::put(str_repeat("#", $this->length));
        foreach ($this->lines as $line) {
            $line = rtrim($line);
            Buffer::put("# {$line}");
        }
        Buffer::put(str_repeat("#", $this->length));
        Buffer::emptyline();
    }

}