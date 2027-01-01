<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Python;

use Ssaezba\PhpFastCode\Facades\Code;

class PyLangSupport
{
    private array $constructs = [
        "comment-line" => \Ssaezba\PhpFastCode\Python\PyCommentLine::class,
        "comment-line-sep" => \Ssaezba\PhpFastCode\Python\PyCommentLineSeparator::class,
        "comment-block" => \Ssaezba\PhpFastCode\Python\PyCommentBlock::class,

        "if" => \Ssaezba\PhpFastCode\Python\PyIf::class,
        "else-if" => \Ssaezba\PhpFastCode\Python\PyElseIf::class,
        "while" => \Ssaezba\PhpFastCode\Python\PyWhile::class,
        "for" => \Ssaezba\PhpFastCode\Python\PyFor::class,

        "class" => \Ssaezba\PhpFastCode\Python\PyClass::class,
        "dictionary" => \Ssaezba\PhpFastCode\Python\PyDictionary::class,
        "lvalue" => \Ssaezba\PhpFastCode\Python\PyLValue::class,
        "sentence" => \Ssaezba\PhpFastCode\Python\PySentence::class,

        "function" => \Ssaezba\PhpFastCode\Python\PyFunction::class,
        "parameter" => \Ssaezba\PhpFastCode\Python\PyParameter::class,

        "try" => \Ssaezba\PhpFastCode\Python\PyTry::class,

        "file" => \Ssaezba\PhpFastCode\Python\PyFile::class,
    ];

    public function __construct()
    {
        Code::addLanguage("python", $this->constructs);
    }
}