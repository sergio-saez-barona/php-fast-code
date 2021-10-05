<?php

namespace ItiCps\Code\C;

use ItiCps\Code\Core\Node;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\Facades\CodeFactory;
use ItiCps\Code\C\CParameter;

class CCodeBlock extends TextBlock
{
    protected $endComment;

    /**
     * CCodeBlock constructor.
     * @param $endComment
     */
    public function __construct($endComment)
    {
        parent::__construct();
        
        $this->endComment = $endComment;
    }


    public function dump()
    {
        Buffer::put("{");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("} /* {$this->endComment} */");
    }
}
