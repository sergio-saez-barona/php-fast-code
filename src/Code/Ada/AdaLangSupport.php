<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Ada;

use Ssaezba\PhpFastCode\Facades\Code;

class AdaLangSupport
{
    private array $constructs = [
        // Comments
        "comment-line" => \Ssaezba\PhpFastCode\Ada\AdaCommentLine::class,
        "comment-line-sep" => \Ssaezba\PhpFastCode\Ada\AdaCommentLineSeparator::class,
        "comment-block" => \Ssaezba\PhpFastCode\Ada\AdaCommentBlock::class,
        "comment-box" => \Ssaezba\PhpFastCode\Ada\AdaCommentBox::class,

        // Control flow
        "if" => \Ssaezba\PhpFastCode\Ada\AdaIf::class,
        "elsif" => \Ssaezba\PhpFastCode\Ada\AdaElsIf::class,
        "else-if" => \Ssaezba\PhpFastCode\Ada\AdaElsIf::class,
        "while" => \Ssaezba\PhpFastCode\Ada\AdaWhile::class,
        "for" => \Ssaezba\PhpFastCode\Ada\AdaFor::class,
        "loop" => \Ssaezba\PhpFastCode\Ada\AdaLoop::class,
        "case-statement" => \Ssaezba\PhpFastCode\Ada\AdaCaseStatement::class,
        "case" => \Ssaezba\PhpFastCode\Ada\AdaCase::class,

        // Declarations
        "var-decl" => \Ssaezba\PhpFastCode\Ada\AdaVarDecl::class,
        "type-decl" => \Ssaezba\PhpFastCode\Ada\AdaTypeDecl::class,
        "subtype-decl" => \Ssaezba\PhpFastCode\Ada\AdaSubtypeDecl::class,
        "type-derived" => \Ssaezba\PhpFastCode\Ada\AdaTypeDerived::class,
        "type-extension" => \Ssaezba\PhpFastCode\Ada\AdaTypeExtension::class,
        "record" => \Ssaezba\PhpFastCode\Ada\AdaRecord::class,
        "declare-block" => \Ssaezba\PhpFastCode\Ada\AdaDeclareBlock::class,
        "l-value" => \Ssaezba\PhpFastCode\Ada\AdaLValue::class,
        "sentence" => \Ssaezba\PhpFastCode\Ada\AdaSentence::class,

        // Subprograms
        "procedure" => \Ssaezba\PhpFastCode\Ada\AdaProcedure::class,
        "function" => \Ssaezba\PhpFastCode\Ada\AdaFunction::class,
        "parameter" => \Ssaezba\PhpFastCode\Ada\AdaParameter::class,

        // Packages
        "package-spec" => \Ssaezba\PhpFastCode\Ada\AdaPackageSpec::class,
        "package-body" => \Ssaezba\PhpFastCode\Ada\AdaPackageBody::class,

        // Generics
        "generic-instance" => \Ssaezba\PhpFastCode\Ada\AdaGenericInstance::class,

        // Context clauses
        "with" => \Ssaezba\PhpFastCode\Ada\AdaWith::class,

        // Files
        "ads-file" => \Ssaezba\PhpFastCode\Ada\AdaFileSpec::class,
        "adb-file" => \Ssaezba\PhpFastCode\Ada\AdaFileBody::class,
        "ada-separate-file" => AdaFileSeparate::class,
    ];

    public function __construct()
    {
        Code::addLanguage("ada", $this->constructs);
    }
}
