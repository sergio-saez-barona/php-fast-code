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
class ClassTest extends CdmlTestCase
{
    public function testEmptyClass(): void
    {
        $this->assertSame("class X;\n", $this->render($this->node("class", "X")));
    }

    public function testClassWithSuperclassInterfacesAndFlags(): void
    {
        $class = $this->node("class", "X", "Base");
        $class->addInterface("I")->addInterface("Core::J");
        $class->setTransient()->setFinal()->setSingleton();
        $class->addAttribute("a", "EString");
        $this->assertSame("class X extends Base implements I, Core::J is transient final singleton {\n    a : EString;\n}\n",
            $this->render($class));
    }

    public function testAbstractClass(): void
    {
        $class = $this->node("class", "X");
        $class->setAbstract();
        $this->assertSame("class X is abstract;\n", $this->render($class));
    }

    public function testFlagsInGrammarOrder(): void
    {
        $class = $this->node("class", "X");
        $class->setSingleton()->setAbstract()->setFinal()->setTransient();
        $this->assertSame("class X is transient final abstract singleton;\n", $this->render($class));
    }

    public function testAnnotationsBeforeTheBrace(): void
    {
        $class = $this->node("class", "X");
        $class->annotate("A", ["k" => "v"])->annotate("B", ["x" => "1", "y" => "2"]);
        $class->addAttribute("a", "EString");
        $expected = "class X\n    with A::k = \"v\"\n    with B details x = \"1\", y = \"2\" {\n    a : EString;\n}\n";
        $this->assertSame($expected, $this->render($class));
    }

    public function testAnnotationsOfAnEmptyClass(): void
    {
        $class = $this->node("class", "X");
        $class->annotate("A", ["k" => "v"]);
        $this->assertSame("class X\n    with A::k = \"v\";\n", $this->render($class));
    }

    public function testInterface(): void
    {
        $interface = $this->node("interface", "I", "J");
        $interface->setVirtual();
        $operation = $interface->addOperation("run", "EString");
        $operation->setStatic()->setVisibility("public");
        $operation->addParameter("a", "EInt");
        $this->assertSame("interface I extends J is virtual {\n    run (a : EInt) : EString;\n}\n",
            $this->render($interface));
    }

    public function testEmptyInterface(): void
    {
        $this->assertSame("interface I {\n}\n", $this->render($this->node("interface", "I")));
    }

    public function testRecord(): void
    {
        $record = $this->node("record", "R");
        $record->setDoc("A record");
        $record->addAttribute("a", "EString");
        $record->addOperation("show");
        $record->addAttributeInit("a", "\"x\"");
        $this->assertSame("/** A record */\nrecord R {\n    a : EString;\n    show ();\n    a = \"x\";\n}\n",
            $this->render($record));
    }

    public function testNewLinesAndComments(): void
    {
        $class = $this->node("class", "X");
        $class->addCommentLine("first");
        $class->addNewLine();
        $class->addAttribute("a", "EString");
        $this->assertSame("class X {\n    // first\n\n    a : EString;\n}\n", $this->render($class));
    }
}
