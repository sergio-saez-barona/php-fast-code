<?php

namespace ItiCps\Code\Ada;

use ItiCps\Code\Facades\Code;

class AdaLangSupport
{
    private array $constructs = [
        // Comments
        "comment-line" => \ItiCps\Code\Ada\AdaCommentLine::class,
        "comment-line-sep" => \ItiCps\Code\Ada\AdaCommentLineSeparator::class,
        "comment-block" => \ItiCps\Code\Ada\AdaCommentBlock::class,
        "comment-box" => \ItiCps\Code\Ada\AdaCommentBox::class,

        // Control flow
        "if" => \ItiCps\Code\Ada\AdaIf::class,
        "elsif" => \ItiCps\Code\Ada\AdaElsIf::class,
        "else-if" => \ItiCps\Code\Ada\AdaElsIf::class,
        "while" => \ItiCps\Code\Ada\AdaWhile::class,
        "for" => \ItiCps\Code\Ada\AdaFor::class,
        "loop" => \ItiCps\Code\Ada\AdaLoop::class,
        "case-statement" => \ItiCps\Code\Ada\AdaCaseStatement::class,
        "case" => \ItiCps\Code\Ada\AdaCase::class,

        // Declarations
        "var-decl" => \ItiCps\Code\Ada\AdaVarDecl::class,
        "type-decl" => \ItiCps\Code\Ada\AdaTypeDecl::class,
        "subtype-decl" => \ItiCps\Code\Ada\AdaSubtypeDecl::class,
        "type-derived" => \ItiCps\Code\Ada\AdaTypeDerived::class,
        "type-extension" => \ItiCps\Code\Ada\AdaTypeExtension::class,
        "record" => \ItiCps\Code\Ada\AdaRecord::class,
        "declare-block" => \ItiCps\Code\Ada\AdaDeclareBlock::class,
        "l-value" => \ItiCps\Code\Ada\AdaLValue::class,
        "sentence" => \ItiCps\Code\Ada\AdaSentence::class,

        // Subprograms
        "procedure" => \ItiCps\Code\Ada\AdaProcedure::class,
        "function" => \ItiCps\Code\Ada\AdaFunction::class,
        "parameter" => \ItiCps\Code\Ada\AdaParameter::class,

        // Packages
        "package-spec" => \ItiCps\Code\Ada\AdaPackageSpec::class,
        "package-body" => \ItiCps\Code\Ada\AdaPackageBody::class,

        // Generics
        "generic-instance" => \ItiCps\Code\Ada\AdaGenericInstance::class,

        // Context clauses
        "with" => \ItiCps\Code\Ada\AdaWith::class,

        // Files
        "ads-file" => \ItiCps\Code\Ada\AdaFileSpec::class,
        "adb-file" => \ItiCps\Code\Ada\AdaFileBody::class,
        "ada-separate-file" => AdaFileSeparate::class,
    ];

    public function __construct()
    {
        Code::addLanguage("ada", $this->constructs);
    }
}
