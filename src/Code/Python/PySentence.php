<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 16:58
 */

namespace ItiCps\Code\Python;

use ItiCps\Code\Core\Text;
use ItiCps\Code\Facades\Buffer;

class PySentence extends Text
{
    /** @var string $sentence */
    private $sentence;
    /** @var string $comment */
    private $comment = "";

    /**
     * PySentence constructor.
     * @param string $sentence
     * @param string $comment
     */
    public function __construct(string $sentence, string $comment = "")
    {
        parent::__construct();

        $this->sentence = $sentence;
        $this->comment = $comment;
    }

    /**
     * @param string $sentence
     * @return PySentence
     */
    public function setSentence(string $sentence)
    {
        $this->sentence = $sentence;

        return $this;
    }

    /**
     * Sets a string as the comment for this sentence
     *
     * @param string $comment
     * @return PySentence
     */
    public function setComment(string $comment)
    {
        $this->comment = $comment;

        return $this;
    }

    public function dump()
    {
        $commentStr = ($this->comment != "") ? " # {$this->comment}" : "";
        Buffer::put("{$this->sentence}{$commentStr}");
    }

}