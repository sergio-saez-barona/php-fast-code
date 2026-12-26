<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Idml;

use Ssaezba\PhpFastCode\Facades\Code;

class IdmlLangSupport
{
    private array $constructs = [
        "comment-line" => IdmlCommentLine::class,
        "comment-block" => IdmlCommentBlock::class,
        "comment-box" => IdmlCommentBox::class,

        "file" => IdmlFile::class,
        "package" => IdmlPackage::class,
        "subpackage" => IdmlSubpackage::class,

        "class" => IdmlClass::class,
        "enum" => IdmlEnum::class,

        "object" => IdmlObject::class,

        "attribute" => IdmlAttributeMember::class,
        "reference" => IdmlReferenceMember::class,
        "operation" => IdmlOperationMember::class,

        "parameter" => IdmlParameter::class,

        "attribute-init" => IdmlAttributeInitialization::class,
        "reference-init" => IdmlReferenceInitialization::class,

        "attribute-list" => IdmlAttributeList::class,
        "datatype-value" => IdmlDatatypeValue::class,

        "object-list" => IdmlObjectList::class,
        "object-value" => IdmlObjectValue::class,

        "literal-value" => IdmlLiteralValue::class,

        "import" => IdmlImport::class,

    ];

    public function __construct()
    {
        Code::addLanguage("idml", $this->constructs);
    }

}
