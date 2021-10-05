<?php

namespace ItiCps\Code\C;

use ItiCps\Code\Core\Node;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\Facades\CodeFactory;
use ItiCps\Code\C\CParameter;

class CCodeBlock extends TextBlock
{
    protected $startComment;
    protected $endComment;

    /**
     * CCodeBlock constructor.
     * @param $endComment
     */
    public function __construct($startComment = "", $endComment = "")
    {
        parent::__construct();
        
        $this->startComment = $startComment;
        $this->endComment = $endComment;
    }


    public function dump()
    {
        if($this->startComment) {
            Buffer::put("/* {$this->startComment} */ {");
        }
        else {
            Buffer::put("{");
        }
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        if($this->endComment) {
            Buffer::put("} /* {$this->endComment} */");
        }
        else {
            Buffer::put("}");
        }

    }
}
