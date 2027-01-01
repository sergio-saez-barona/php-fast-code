<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\C;

use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;

class CCodeBlock extends TextBlock
{
    protected $startComment;
    protected $endComment;

    /**
     * CCodeBlock constructor.
     * @param string $startComment
     * @param string $endComment
     */
    public function __construct(string $startComment = "", string $endComment = "")
    {
        parent::__construct();

        $this->startComment = $startComment;
        $this->endComment = $endComment;
    }


    public function dump(): void
    {
        if ($this->startComment) {
            Buffer::put("{ /* {$this->startComment} */");
        } else {
            Buffer::put("{");
        }
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        if ($this->endComment) {
            Buffer::put("} /* {$this->endComment} */");
        } else {
            Buffer::put("}");
        }

    }
}
