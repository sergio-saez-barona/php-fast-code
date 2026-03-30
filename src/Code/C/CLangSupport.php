<?php
/*
 * php-fast-code
 * @file: CLangSupport.php
 * @author: ssaez
 */

namespace ItiCps\Code\C;

use ItiCps\Code\Facades\Code;

class CLangSupport
{
    private array $constructs = [
        "comment-line" => \ItiCps\Code\C\CCommentLine::class,
        "comment-line-sep" => \ItiCps\Code\C\CCommentLineSeparator::class,
        "comment-block" => \ItiCps\Code\C\CCommentBlock::class,

        "if" => \ItiCps\Code\C\CIf::class,
        "else-if" => \ItiCps\Code\C\CElseIf::class,
        "switch" => \ItiCps\Code\C\CSwitch::class,
        "case" => \ItiCps\Code\C\CCase::class,
        "while" => \ItiCps\Code\C\CWhile::class,
        "do" => \ItiCps\Code\C\CDo::class,
        "for" => \ItiCps\Code\C\CFor::class,

        "var-decl" => \ItiCps\Code\C\CVarDecl::class,
        "typedef" => \ItiCps\Code\C\CTypedef::class,
        "struct-decl" => \ItiCps\Code\C\CStructDecl::class,
        "lvalue" => \ItiCps\Code\C\CLValue::class,
        "sentence" => \ItiCps\Code\C\CSentence::class,

        "code-block" => \ItiCps\Code\C\CCodeBlock::class,
        "function" => \ItiCps\Code\C\CFunction::class,
        "parameter" => \ItiCps\Code\C\CParameter::class,

        "cfile" => \ItiCps\Code\C\CFileBody::class,
        "hfile" => \ItiCps\Code\C\CFileSpec::class,
    ];

    public function __construct()
    {
        Code::addLanguage("c", $this->constructs);
    }

}