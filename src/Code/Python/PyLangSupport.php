<?php
/*
 * php-fast-code
 * @file: PyLangSupport.php
 * @author: ssaez
 */

namespace ItiCps\Code\Python;

use ItiCps\Code\Facades\Code;

class PyLangSupport
{
    private array $constructs = [
        "comment-line" => \ItiCps\Code\Python\PyCommentLine::class,
        "comment-line-sep" => \ItiCps\Code\Python\PyCommentLineSeparator::class,
        "comment-block" => \ItiCps\Code\Python\PyCommentBlock::class,

        "if" => \ItiCps\Code\Python\PyIf::class,
        "else-if" => \ItiCps\Code\Python\PyElseIf::class,
        "while" => \ItiCps\Code\Python\PyWhile::class,
        "for" => \ItiCps\Code\Python\PyFor::class,

        "class" => \ItiCps\Code\Python\PyClass::class,
        "dictionary" => \ItiCps\Code\Python\PyDictionary::class,
        "l-value" => \ItiCps\Code\Python\PyLValue::class,
        "sentence" => \ItiCps\Code\Python\PySentence::class,

        "function" => \ItiCps\Code\Python\PyFunction::class,
        "parameter" => \ItiCps\Code\Python\PyParameter::class,

        "try" => \ItiCps\Code\Python\PyTry::class,

        "file" => \ItiCps\Code\Python\PyFile::class,
    ];

    public function __construct()
    {
        Code::addLanguage("python", $this->constructs);
    }
}