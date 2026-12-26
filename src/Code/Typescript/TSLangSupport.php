<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Typescript;

use Ssaezba\PhpFastCode\Facades\Code;

class TSLangSupport
{
    private array $constructs = [
        "comment-line" => \Ssaezba\PhpFastCode\Typescript\TSCommentLine::class,
        "comment-line-sep" => \Ssaezba\PhpFastCode\Typescript\TSCommentLineSeparator::class,
        "comment-block" => \Ssaezba\PhpFastCode\Typescript\TSCommentBlock::class,

        "class" => \Ssaezba\PhpFastCode\Typescript\TSClass::class,
        "type" => \Ssaezba\PhpFastCode\Typescript\TSType::class,
        "data-type" => \Ssaezba\PhpFastCode\Typescript\TSDataType::class,
        "enum" => \Ssaezba\PhpFastCode\Typescript\TSEnum::class,

        "if" => \Ssaezba\PhpFastCode\Typescript\TSIf::class,
        "else-if" => \Ssaezba\PhpFastCode\Typescript\TSElseIf::class,
        "switch" => \Ssaezba\PhpFastCode\Typescript\TSSwitch::class,
        "case" => \Ssaezba\PhpFastCode\Typescript\TSCase::class,
        "for" => \Ssaezba\PhpFastCode\Typescript\TSFor::class,
        "for-each" => \Ssaezba\PhpFastCode\Typescript\TSForEach::class,

        "var-decl" => \Ssaezba\PhpFastCode\Typescript\TSVarDecl::class,
        "lvalue" => \Ssaezba\PhpFastCode\Typescript\TSLValue::class,
        "sentence" => \Ssaezba\PhpFastCode\Typescript\TSSentence::class,

        "member" => \Ssaezba\PhpFastCode\Typescript\TSMember::class,

        "method" => \Ssaezba\PhpFastCode\Typescript\TSMethod::class,
        "parameter" => \Ssaezba\PhpFastCode\Typescript\TSParameter::class,
        "chain" => \Ssaezba\PhpFastCode\Typescript\TSChain::class,

        "import" => \Ssaezba\PhpFastCode\Typescript\TSImport::class,

        "file" => \Ssaezba\PhpFastCode\Typescript\TSFile::class,
    ];

    public function __construct()
    {
        Code::addLanguage("ts", $this->constructs);
    }

}