<?php


namespace Ssaezba\PhpFastCode\Cdml;


use Ssaezba\PhpFastCode\Facades\Buffer;

class CdmlCommentBox extends CdmlCommentBlock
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