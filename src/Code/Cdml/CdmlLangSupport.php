<?php
/*
 * php-fast-code
 * @file: CdmlLangSupport.php
 * @author: ssaez
 */

namespace Ssaezba\PhpFastCode\Cdml;

use Ssaezba\PhpFastCode\Facades\Code;

class CdmlLangSupport
{
    private array $constructs = [
        "comment-line" => CdmlCommentLine::class,
        "comment-block" => CdmlCommentBlock::class,
        "comment-box" => CdmlCommentBox::class,

        "file" => CdmlFile::class,
        "package" => CdmlPackage::class,
        "subpackage" => CdmlSubpackage::class,

        "class" => CdmlClass::class,
        "enum" => CdmlEnum::class,

        "object" => CdmlObject::class,

        "attribute" => CdmlAttributeMember::class,
        "reference" => CdmlReferenceMember::class,
        "operation" => CdmlOperationMember::class,

        "parameter" => CdmlParameter::class,

        "attribute-init" => CdmlAttributeInitialization::class,
        "reference-init" => CdmlReferenceInitialization::class,

        "attribute-list" => CdmlAttributeList::class,
        "datatype-value" => CdmlDatatypeValue::class,

        "object-list" => CdmlObjectList::class,
        "object-value" => CdmlObjectValue::class,

        "literal-value" => CdmlLiteralValue::class,

        "import" => CdmlImport::class,

    ];

    public function __construct()
    {
        Code::addLanguage("cdml", $this->constructs);
    }

}
