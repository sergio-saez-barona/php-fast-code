<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\C;

use Ssaezba\PhpFastCode\Facades\Code;

class CLangSupport
{
    private array $constructs = [
        "comment-line" => \Ssaezba\PhpFastCode\C\CCommentLine::class,
        "comment-line-sep" => \Ssaezba\PhpFastCode\C\CCommentLineSeparator::class,
        "comment-block" => \Ssaezba\PhpFastCode\C\CCommentBlock::class,

        "if" => \Ssaezba\PhpFastCode\C\CIf::class,
        "else-if" => \Ssaezba\PhpFastCode\C\CElseIf::class,
        "switch" => \Ssaezba\PhpFastCode\C\CSwitch::class,
        "case" => \Ssaezba\PhpFastCode\C\CCase::class,
        "while" => \Ssaezba\PhpFastCode\C\CWhile::class,
        "do" => \Ssaezba\PhpFastCode\C\CDo::class,
        "for" => \Ssaezba\PhpFastCode\C\CFor::class,

        "var-decl" => \Ssaezba\PhpFastCode\C\CVarDecl::class,
        "typedef" => \Ssaezba\PhpFastCode\C\CTypedef::class,
        "struct-decl" => \Ssaezba\PhpFastCode\C\CStructDecl::class,
        "lvalue" => \Ssaezba\PhpFastCode\C\CLValue::class,
        "sentence" => \Ssaezba\PhpFastCode\C\CSentence::class,

        "code-block" => \Ssaezba\PhpFastCode\C\CCodeBlock::class,
        "function" => \Ssaezba\PhpFastCode\C\CFunction::class,
        "parameter" => \Ssaezba\PhpFastCode\C\CParameter::class,

        "cfile" => \Ssaezba\PhpFastCode\C\CFileBody::class,
        "hfile" => \Ssaezba\PhpFastCode\C\CFileSpec::class,
    ];

    public function __construct()
    {
        Code::addLanguage("c", $this->constructs);
    }

}