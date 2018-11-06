<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 16:58
 */

namespace ItiCps\Support\Code\C;


class CSentence extends CBlock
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
    public function setComment($comment)
    {
        $this->comment = $comment;
        return $this;
    }

    public function dump()
    {
        $commentStr = ($this->comment != "") ? " // {$this->comment}" : "";
        $this->put("{$this->sentence};{$commentStr}");
    }

    public function add($block)
    {
        throw new \Exception("Sentences do not accept any nested element");
    }
}