<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 16:58
 */

namespace ItiCps\Code\C;

use ItiCps\Code\Core\Text;
use ItiCps\Code\Facades\Buffer;

class CSentence extends Text
{
    /** @var string $sentence */
    private $sentence;
    /** @var string $comment */
    private $comment = "";

    /**
     * CSentence constructor.
     * @param string $sentence
     * @param string $commant
     */
    public function __construct(string $sentence, string $commant = "")
    {
        parent::__construct();

        $this->sentence = $sentence;
    }

    /**
     * @param string $sentence
     * @return CSentence
     */
    public function setSentence(string $sentence)
    {
        $this->sentence = $sentence;

        return $this;
    }

    /**
     * @param string $comment
     * @return CSentence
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