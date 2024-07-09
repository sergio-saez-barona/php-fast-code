<?php
/*
 * php-fast-code
 * @file: TSLangSupport.php
 * @author: ssaez
 */

namespace ItiCps\Code\Typescript;

use ItiCps\Code\Facades\Code;

class TSLangSupport
{
    private array $constructs = [
        "comment-line" => \ItiCps\Code\Typescript\TSCommentLine::class,
        "comment-line-sep" => \ItiCps\Code\Typescript\TSCommentLineSeparator::class,
        "comment-block" => \ItiCps\Code\Typescript\TSCommentBlock::class,

        "class" => \ItiCps\Code\Typescript\TSClass::class,
        "type" => \ItiCps\Code\Typescript\TSType::class,
        "data-type" => \ItiCps\Code\Typescript\TSDataType::class,
        "enum" => \ItiCps\Code\Typescript\TSEnum::class,

        "if" => \ItiCps\Code\Typescript\TSIf::class,
        "else-if" => \ItiCps\Code\Typescript\TSElseIf::class,
        "switch" => \ItiCps\Code\Typescript\TSSwitch::class,
        "case" => \ItiCps\Code\Typescript\TSCase::class,
        "for" => \ItiCps\Code\Typescript\TSFor::class,
        "for-each" => \ItiCps\Code\Typescript\TSForEach::class,

        "var-decl" => \ItiCps\Code\Typescript\TSVarDecl::class,
        "l-value" => \ItiCps\Code\Typescript\TSLValue::class,
        "sentence" => \ItiCps\Code\Typescript\TSSentence::class,

        "member" => \ItiCps\Code\Typescript\TSMember::class,

        "method" => \ItiCps\Code\Typescript\TSMethod::class,
        "parameter" => \ItiCps\Code\Typescript\TSParameter::class,
        "chain" => \ItiCps\Code\Typescript\TSChain::class,

        "import" => \ItiCps\Code\Typescript\TSImport::class,

        "file" => \ItiCps\Code\Typescript\TSFile::class,
    ];

    public function __construct()
    {
        Code::addLanguage("ts", $this->constructs);
    }

}