<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Cdml;
use Ssaezba\PhpFastCode\Facades\Code;

/**
 * Language support to write CDML 2 models.
 *
 * It extends the core nodes only: the statements of C have no use in CDML.
 * The nodes do not validate the grammar, `cdt-datamodel-tool check` does.
 */
class CdmlLangSupport
{
    private array $constructs = [
        "comment-line" => CdmlCommentLine::class,
        "comment-block" => CdmlCommentBlock::class,
        "file" => CdmlFile::class,
        "import" => CdmlImport::class,
        "extension" => CdmlExtension::class,
        "package" => CdmlPackage::class,
        "enum" => CdmlEnum::class,
        "enum-literal" => CdmlEnumLiteral::class,
        "record" => CdmlRecord::class,
        "basic-type" => CdmlBasicType::class,
        "representation" => CdmlRepresentation::class,
        "class" => CdmlClass::class,
        "interface" => CdmlInterface::class,
        "attribute" => CdmlAttribute::class,
        "reference" => CdmlReference::class,
        "operation" => CdmlOperation::class,
        "parameter" => CdmlParameter::class,
        "attribute-init" => CdmlAttributeInit::class,
        "reference-init" => CdmlReferenceInit::class,
    ];

    public function __construct()
    {
        Code::addLanguage("cdml", $this->constructs);
    }
}
