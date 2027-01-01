<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Tests\RoundTrip\Models;
use Ssaezba\PhpFastCode\Cdml\CdmlValue;
use Ssaezba\PhpFastCode\Core\Node;
use Ssaezba\PhpFastCode\Facades\CodeFactory;
/**
 * Builds models/datamodel-subset.cdml, a self-contained part of datamodel-tool/spec/model/datamodel.cdml
 */
class DatamodelSubset
{
    public static function build(): Node
    {
        $file = CodeFactory::create("file", "datamodel-subset");
        $file->at("imports")->addImport("parser-support.cdml", "Input");
        $package = $file->at("package")->addPackage("Ssaezba.DataModel.Model");
        $package->addCommentLine("Stub of the classifier class of datamodel.cdml, to keep the subset self-contained");
        $package->addClass("EClassifier", "ENamedElement")->setAbstract();
        self::enum($package, "ClassifierKind",
            ["none", "ClassType", "InterfaceType", "RecordType", "EnumType", "BasicType"]);
        $package->addCommentLine("Type references");
        $reference = $package->addClass("ETypeReference", "EElementReference");
        $reference->addReference("classifier", "EClassifier", CdmlValue::optional());
        $reference->addAttribute("localName", "EString")->setDerived()->setPermission("readonly");
        $reference->addAttribute("fullName", "EString")->setDerived()->setPermission("readonly");
        $reference->addOperation("checkClassifierKind")->addParameter("kind", "ClassifierKind");
        $package->addClass("EElementReference", "ENamedElement")->addAttribute("packageAlias", "EString");
        $package->addCommentLine("Typed element");
        $typed = $package->addClass("ETypedElement", "EModelElement")->setAbstract();
        $typed->addCommentLine("Type is optional since Operations are ETypedElements but they can be void");
        $typed->addReference("type", "ETypeReference", CdmlValue::optional(), "=>");
        $typed->addReference("cardinality", "ElementCardinality", "", "=>");
        $typed->addReferenceInit("cardinality", CdmlValue::object("SingleCardinality"));
        $cardinality = $package->addClass("ElementCardinality", "Input::ParserNode")->setAbstract();
        $cardinality->addAttribute("kind", "CardinalityKind");
        $single = $package->addClass("SingleCardinality", "ElementCardinality");
        $single->addAttributeInit("kind", "Single");
        $single->addAttribute("required", "EBoolean", "", "true")->annotate("eData", ["get" => "is"]);
        $single->addOperation("createOptional", "SingleCardinality", "", "->")->setStatic();
        $array = $package->addClass("ArrayCardinality", "ElementCardinality");
        $array->addAttributeInit("kind", "Array");
        $array->addAttribute("min", "EInt", "", "0");
        $array->addAttribute("max", "EInt", "", "0");
        $map = $package->addClass("MapCardinality", "ElementCardinality");
        $map->addAttributeInit("kind", "Map");
        $map->addAttribute("usedIndex", "EString", "", CdmlValue::string(""));
        $package->addCommentLine("Root elements");
        $element = $package->addClass("EModelElement", "ENamedElement")->setAbstract();
        $element->addReference("annotations", "EAnnotation", CdmlValue::map("name"), "=>");
        $find = $element->addOperation("findAnnotationValue", "EString", CdmlValue::optional());
        $find->addParameter("detail", "EString");
        $find->addParameter("key", "EString");
        $package->addClass("ENamedElement", "Input::ParserNode")->setAbstract()->addAttribute("name", "EString");
        $package->addCommentLine("EAnnotations");
        $package->addClass("EAnnotation", "ENamedElement")
            ->addReference("details", "EDetail", CdmlValue::map("key"), "=>");
        $detail = $package->addClass("EDetail", "Input::ParserNode");
        $detail->addAttribute("key", "EString");
        $detail->addAttribute("value", "EString");
        self::enum($package, "ExtensionConstraint", ["none", "abstract", "final"]);
        $permission = $package->addEnum("Permission");
        $permission->addEnumLiteral("ReadWrite", "read-write");
        $permission->addEnumLiteral("ReadOnly", "read-only");
        $permission->addEnumLiteral("WriteOnly", "write-only");
        self::enum($package, "ReferenceRelationship", ["normal", "containment", "owner"]);
        self::enum($package, "ReferenceResolution", ["immediate", "volatile", "lazy"]);
        self::enum($package, "CardinalityKind", ["Single", "Array", "Map"]);
        self::enum($package, "TypeUsage", ["member", "parameter", "return"]);
        self::enum($package, "ParameterDirection", ["in", "inout", "out"]);
        self::enum($package, "Visibility", ["internal", "public", "protected", "private"]);
        self::enum($package, "DataKind", ["none", "value", "reference"]);
        self::enum($package, "NativeKind", ["normal", "aliased", "reference"]);
        return $file;
    }
    private static function enum(Node $package, string $name, array $literals): void
    {
        $enum = $package->addEnum($name);
        foreach ($literals as $literal) {
            $enum->addEnumLiteral($literal);
        }
    }
}
