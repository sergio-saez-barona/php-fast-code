<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 16:58
 */

namespace ItiCps\Code\C;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\Text;

class CSentence extends Text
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
        Buffer::put("{$this->sentence};{$commentStr}");
    }

}