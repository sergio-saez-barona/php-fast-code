<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Tests\Cdml;
use Ssaezba\PhpFastCode\Tests\CdmlTestCase;
use Ssaezba\PhpFastCode\Cdml\CdmlValue;

class BasicTypeTest extends CdmlTestCase
{
    public function testBasicTypeWithRepresentations(): void
    {
        $type = $this->node("basic-type", "EDouble");
        $type->addRepresentation("php", "float", CdmlValue::string("0.0"));
        $type->addRepresentation("c++", "std::string", null, "reference", ["<string>", "b"]);
        $type->addRepresentation("ada", "Long_Float", "0.0", "aliased");
        $type->addRepresentation("c", "double");
        $expected = <<<'CDML'
type EDouble {
    in "php" as "float" = "0.0";
    in "c++" as "std::string" is reference requires "<string>", "b";
    in "ada" as "Long_Float" = 0.0 is aliased;
    in "c" as "double";
}

CDML;
        $this->assertSame($expected, $this->render($type));
    }

    public function testRepresentationAnnotations(): void
    {
        $type = $this->node("basic-type", "T");
        $type->annotate("A", ["a" => "1", "b" => "2"]);
        $type->addRepresentation("php", "int")->annotate("X", ["k" => "v"]);
        $this->assertSame("type T\n    with A details a = \"1\", b = \"2\" {\n    in \"php\" as \"int\"\n        with X::k = \"v\";\n}\n",
            $this->render($type));
    }
}
