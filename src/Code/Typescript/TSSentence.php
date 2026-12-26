<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 16:58
 */

namespace Ssaezba\PhpFastCode\Typescript;

use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

class TSSentence extends Text
{
    private string $sentence;
    private string $comment;

    /**
     * TSSentence constructor.
     * @param string $sentence
     * @param string $comment
     */
    public function __construct(string $sentence, string $comment = "")
    {
        $this->sentence = $sentence;
        $this->comment = $comment;
    }

    /**
     * @param string $sentence
     * @return TSSentence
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
     * @return TSSentence
     */
    public function setComment(string $comment): static
    {
        $this->comment = $comment;

        return $this;
    }

    public function dump(): void
    {
        $commentStr = ($this->comment != "") ? " // {$this->comment}" : "";
        Buffer::put("{$this->sentence};{$commentStr}");
    }

}