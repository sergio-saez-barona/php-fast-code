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
    private string $sentence;
    private string $comment = "";

    /**
     * CSentence constructor.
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
     * @return CSentence
     */
    public function setSentence(string $sentence): static
    {
        $this->sentence = $sentence;

        return $this;
    }

    /**
     * Sets a string as the comment for this sentence
     *
     * @param string $comment
     * @return CSentence
     */
    public function setComment(string $comment): static
    {
        $this->comment = $comment;

        return $this;
    }

    public function dump(): void
    {
        $commentStr = (!empty($this->comment)) ? " // {$this->comment}" : "";
        Buffer::put("{$this->sentence};{$commentStr}");
    }

}