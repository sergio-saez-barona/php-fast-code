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
class EnumTest extends CdmlTestCase
{
    public function testEnum(): void
    {
        $enum = $this->node("enum", "Status");
        $enum->addEnumLiteral("Open", "open", 1);
        $enum->addEnumLiteral("Closed", "", 2);
        $enum->addEnumLiteral("Pending");
        $this->assertSame("enum Status {\n    Open as \"open\" = 1,\n    Closed = 2,\n    Pending\n}\n",
            $this->render($enum));
    }

    public function testLiteralNameIsQuotedWhenItIsNotAnIdentifier(): void
    {
        $enum = $this->node("enum", "Op");
        $enum->addEnumLiteral("+", "plus");
        $enum->addEnumLiteral("a-b");
        $this->assertSame("enum Op {\n    \"+\" as \"plus\",\n    \"a-b\"\n}\n", $this->render($enum));
    }

    public function testAnnotationsAndDoc(): void
    {
        $enum = $this->node("enum", "E");
        $enum->setDoc("Doc")->annotate("A", ["k" => "v"]);
        $enum->addEnumLiteral("X")->setDoc("The X");
        $enum->addEnumLiteral("Y");
        $this->assertSame("/** Doc */\nenum E\n    with A::k = \"v\" {\n    /** The X */\n    X,\n    Y\n}\n",
            $this->render($enum));
    }
}
