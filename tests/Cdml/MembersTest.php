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

class MembersTest extends CdmlTestCase
{
    public function testSimpleAttribute(): void
    {
        $this->assertSame("name : EString;\n", $this->render($this->node("attribute", "name", "EString")));
    }

    public function testAttributeCardinalities(): void
    {
        $this->assertSame("a : EString ?;\n",
            $this->render($this->node("attribute", "a", "EString", CdmlValue::optional())));
        $this->assertSame("a : EString [];\n",
            $this->render($this->node("attribute", "a", "EString", CdmlValue::array())));
        $this->assertSame("a : EString [1..];\n",
            $this->render($this->node("attribute", "a", "EString", CdmlValue::array(1))));
        $this->assertSame("a : EString [..5];\n",
            $this->render($this->node("attribute", "a", "EString", CdmlValue::array(null, 5))));
        $this->assertSame("a : EString [1..5];\n",
            $this->render($this->node("attribute", "a", "EString", CdmlValue::array(1, 5))));
        $this->assertSame("a : EString {};\n",
            $this->render($this->node("attribute", "a", "EString", CdmlValue::map())));
        $this->assertSame("a : Task { title };\n",
            $this->render($this->node("attribute", "a", "Task", CdmlValue::map("title"))));
    }

    public function testAttributeValue(): void
    {
        $this->assertSame("a : EString = \"x\";\n",
            $this->render($this->node("attribute", "a", "EString", "", CdmlValue::string("x"))));
        $this->assertSame("a : EType = @Other;\n",
            $this->render($this->node("attribute", "a", "EType", "", CdmlValue::type("Other"))));
        $this->assertSame("a : EInt ? = 3;\n",
            $this->render($this->node("attribute", "a", "EInt", "?", "3")));
    }

    public function testAttributeFlags(): void
    {
        $attribute = $this->node("attribute", "a", "EString");
        $attribute->setVisibility("private")->setTransient()->setDerived()->setPermission("readonly");
        $this->assertSame("a : EString is private transient derived readonly;\n", $this->render($attribute));
        $attribute = $this->node("attribute", "a", "EString");
        $attribute->setPermission("writeonly");
        $this->assertSame("a : EString is writeonly;\n", $this->render($attribute));
    }

    public function testAttributeAlias(): void
    {
        $attribute = $this->node("attribute", "a", "EString");
        $attribute->setAlias("owner", "name")->setVisibility("public");
        $this->assertSame("a : EString alias owner.name is public;\n", $this->render($attribute));
    }

    public function testAttributeAnnotationsAndDoc(): void
    {
        $attribute = $this->node("attribute", "a", "EString");
        $attribute->setDoc("Doc")->annotate("eData", ["get" => "is"])->setDerived();
        $this->assertSame("/** Doc */\na : EString is derived\n    with eData::get = \"is\";\n", $this->render($attribute));
    }

    public function testReferences(): void
    {
        $this->assertSame("r -> Other;\n", $this->render($this->node("reference", "r", "Other")));
        $this->assertSame("r => Other [];\n", $this->render($this->node("reference", "r", "Other", "[]", "=>")));
        $this->assertSame("r ->> Other ?;\n", $this->render($this->node("reference", "r", "Other", "?", "->>")));
    }

    public function testReferenceWithTargetAndMapCardinality(): void
    {
        $reference = $this->node("reference", "types", "EClassifier", CdmlValue::map("name"), "=>");
        $reference->setTarget("package");
        $this->assertSame("types => package : EClassifier { name };\n", $this->render($reference));
    }

    public function testReferenceRefinesAndFlags(): void
    {
        $reference = $this->node("reference", "r", "Other");
        $reference->setRefines("base")->setVisibility("protected")->setDerived();
        $this->assertSame("r -> Other refines base is protected derived;\n", $this->render($reference));
    }

    public function testReferenceResolution(): void
    {
        $reference = $this->node("reference", "r", "Other");
        $reference->setResolution("lazy");
        $this->assertSame("r -> Other is lazy;\n", $this->render($reference));
        $reference->setResolution("volatile")->setVisibility("public");
        $this->assertSame("r -> Other is public volatile;\n", $this->render($reference));
    }

    public function testReferenceValue(): void
    {
        $reference = $this->node("reference", "r", "Other");
        $reference->setValue("Impl");
        $this->assertSame("r -> Other <- Impl;\n", $this->render($reference));
    }

    public function testOperations(): void
    {
        $this->assertSame("run ();\n", $this->render($this->node("operation", "run")));
        $this->assertSame("run () : EString;\n", $this->render($this->node("operation", "run", "EString")));
        $this->assertSame("run () : EString [];\n",
            $this->render($this->node("operation", "run", "EString", "[]")));
        $this->assertSame("run () -> Other { name };\n",
            $this->render($this->node("operation", "run", "Other", "{ name }", "->")));
    }

    public function testOperationFlags(): void
    {
        $operation = $this->node("operation", "run", "EString");
        $operation->setVisibility("public")->setFinal()->setStatic();
        $this->assertSame("run () : EString is public final static;\n", $this->render($operation));
        $operation = $this->node("operation", "run");
        $operation->setAbstract();
        $this->assertSame("run () is abstract;\n", $this->render($operation));
        $operation = $this->node("operation", "run");
        $operation->setStatic();
        $this->assertSame("run () is static;\n", $this->render($operation));
    }

    public function testParameters(): void
    {
        $operation = $this->node("operation", "run", "EBoolean");
        $operation->addParameter("a", "EString");
        $operation->addParameter("b", "Other", "[]", "out", "->");
        $operation->addParameter("c", "EInt", "?", "inout", ":", "3");
        $operation->addParameter("d", "EInt", "", "in", ":", "4");
        $this->assertSame("run (a : EString, out b -> Other [], inout c : EInt ? = 3, in d : EInt = 4) : EBoolean;\n",
            $this->render($operation));
    }

    public function testOperationAnnotations(): void
    {
        $operation = $this->node("operation", "run");
        $operation->annotate("A", ["k" => "v"])->setStatic();
        $this->assertSame("run () is static\n    with A::k = \"v\";\n", $this->render($operation));
    }

    public function testInits(): void
    {
        $this->assertSame("a = 3;\n", $this->render($this->node("attribute-init", "a", "3")));
        $this->assertSame("r <- Other { a = 1 };\n",
            $this->render($this->node("reference-init", "r", "Other { a = 1 }")));
    }
}
