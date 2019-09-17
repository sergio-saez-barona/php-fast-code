<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 16:58
 */

namespace ItiCps\Support\Code\C;

use ItiCps\Support\Code\Expression;
use ItiCps\Support\Code\FinalNode;

class CSentence extends FinalNode
{
    private $sentence;
    private $comment = "";

    /**
     * CSentence constructor.
     * @param $sentence
     */
    public function __construct($sentence)
    {
        parent::__construct();

        $this->sentence = $sentence;
    }

    /**
     * @param mixed $sentence
     */
    public function setSentence($sentence)
    {
        $this->sentence = $sentence;
        return $this;
    }

    /**
     * @param mixed $comment
     */
    public function setComment(string $comment)
    {
        $this->comment = $comment;
        return $this;
    }

    public function dump()
    {
        $commentStr = ($this->comment != "") ? " // {$this->comment}" : "";
        $this->put("{$this->sentence};{$commentStr}");
    }

}