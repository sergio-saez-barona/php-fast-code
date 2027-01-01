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

class ValuesTest extends CdmlTestCase
{
    public function testString(): void
    {
        $this->assertSame('"abc"', CdmlValue::string("abc"));
        $this->assertSame('"a\"b\\\\c\nd"', CdmlValue::string("a\"b\\c\nd"));
    }

    public function testType(): void
    {
        $this->assertSame("@Core::EString", CdmlValue::type("Core::EString"));
    }

    public function testRecordAndList(): void
    {
        $this->assertSame('{ a = 1, b = "x" }', CdmlValue::record(["a" => "1", "b" => CdmlValue::string("x")]));
        $this->assertSame("[1, 2]", CdmlValue::list(["1", "2"]));
        $this->assertSame("[]", CdmlValue::list([]));
    }

    public function testObjects(): void
    {
        $this->assertSame("T {}", CdmlValue::object("T"));
        $this->assertSame("T { a = 1, r <- Other }", CdmlValue::object("T", ["a" => "1"], ["r" => "Other"]));
        $this->assertSame("[T { a = 1 }, T {}]",
            CdmlValue::objects([CdmlValue::object("T", ["a" => "1"]), CdmlValue::object("T")]));
    }

    public function testCardinalities(): void
    {
        $this->assertSame("?", CdmlValue::optional());
        $this->assertSame("[]", CdmlValue::array());
        $this->assertSame("[2..3]", CdmlValue::array(2, 3));
        $this->assertSame("{}", CdmlValue::map());
        $this->assertSame("{ name }", CdmlValue::map("name"));
    }

    public function testAnnotationValuesAreStrings(): void
    {
        $class = $this->node("class", "X");
        $class->annotate("A", ["n" => 3, "q" => "a \"b\""]);
        $this->assertSame("class X\n    with A details n = \"3\", q = \"a \\\"b\\\"\";\n", $this->render($class));
    }

    public function testValuesInMembers(): void
    {
        $record = $this->node("attribute-init", "p", CdmlValue::record(["a" => "1"]));
        $this->assertSame("p = { a = 1 };\n", $this->render($record));
    }
}
