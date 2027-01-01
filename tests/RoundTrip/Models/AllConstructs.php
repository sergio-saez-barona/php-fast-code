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
 * Builds models/all-constructs.cdml, which uses every construct of the CDML grammar
 */
class AllConstructs
{
    public static function build(): Node
    {
        $file = CodeFactory::create("file", "all-constructs");
        $file->at("imports")->addImport("parser-support.cdml", "Input");
        $file->at("extensions")->addExtension("http://example.org/ext", "ext");
        $package = $file->at("package")->addPackage("Probe.All.Constructs", true);
        $package->addCommentLine("Every construct of the CDML grammar");
        $package->addCommentBlock("A block comment");
        self::types($package);
        self::interfaces($package);
        self::classes($package);
        self::thing($package->addClass("Thing", "Base"));
        return $file;
    }
    private static function types(Node $package): void
    {
        $money = $package->addBasicType("Money");
        $money->addRepresentation("php", "float", "0.0");
        $money->addRepresentation("ada", "Long_Float", "0.0", "aliased", ["Ada.Numerics", "Interfaces"]);
        $money->addRepresentation("c++", "Money", null, "reference");
        $level = $package->addEnum("Level");
        $level->addEnumLiteral("Low", "low", 1);
        $level->addEnumLiteral("Medium level", "medium", 2);
        $level->addEnumLiteral("High");
        $point = $package->addRecord("Point");
        $point->addAttribute("x", "EInt");
        $point->addAttribute("y", "EInt", "", "0");
        $point->addOperation("distance", "EDouble")->addParameter("other", "Point");
        $point->addAttributeInit("x", "1");
    }
    private static function interfaces(Node $package): void
    {
        $named = $package->addInterface("Named");
        $named->addOperation("getName", "EString");
        $rename = $named->addOperation("rename");
        $rename->addParameter("newName", "EString", "", "in");
        $rename->addParameter("times", "EInt", "", "inout");
        $rename->addParameter("ok", "EBoolean", "", "out");
        $labelled = $package->addInterface("Labelled", "Named")->setVirtual();
        $labelled->addOperation("getLabel", "EString");
    }
    private static function classes(Node $package): void
    {
        $package->addClass("Plain");
        $package->addClass("Empty")->addNewLine();
        $package->addClass("Transient")->setTransient()->setFinal()->setSingleton();
        $package->addClass("Transient2")->addInterface("Named")->setTransient()->setAbstract();
        $item = $package->addClass("Item");
        $item->addAttribute("label", "EString");
        $item->addReference("next", "Item", "", "=>");
        $package->addClass("Base")->setAbstract()->addAttribute("id", "EInt");
    }
    private static function thing($thing): void
    {
        $thing->addInterface("Named")->addInterface("Labelled")->setFinal()->setSingleton();
        $thing->annotate("Doc", ["text" => "A thing"]);
        $thing->annotate("Meta", ["author" => "me", "since" => "1.0"]);
        $thing->addCommentLine("Attributes");
        $thing->addAttribute("name", "EString");
        $thing->addAttribute("t", "EInt");
        $thing->addAttribute("a", "EString");
        $thing->addAttribute("pt", "Point");
        $thing->addAttribute("te", "EString");
        $thing->addAttribute("pts", "Point", CdmlValue::array());
        $thing->addAttribute("b", "EString", CdmlValue::optional());
        $thing->addAttribute("c", "EInt", CdmlValue::array());
        $thing->addAttribute("d", "EInt", CdmlValue::array(1));
        $thing->addAttribute("e", "EInt", CdmlValue::array(null, 5));
        $thing->addAttribute("f", "EInt", CdmlValue::array(1, 5));
        $thing->addAttribute("g", "EString", CdmlValue::map());
        $thing->addAttribute("i", "EInt", "", "3");
        $thing->addAttribute("j", "EDouble", "", "1.5");
        $thing->addAttribute("k", "EString", "", CdmlValue::string("text"));
        $thing->addAttribute("l", "Level", "", "High");
        $thing->addAttribute("m", "EString", "", CdmlValue::type("Thing"));
        $thing->addAttribute("n", "EInt")->setVisibility("private");
        $thing->addAttribute("o", "EInt")->setVisibility("public")->setTransient()->setDerived()
            ->setPermission("readonly");
        $thing->addAttribute("p", "EInt")->setDerived()->setPermission("writeonly");
        $thing->addAttribute("q", "EInt")->setVisibility("internal")->setTransient();
        $thing->addAttribute("r", "EInt")->setAlias("s", "t");
        $thing->addAttribute("u", "EInt")->setAlias("s", "t")->setVisibility("protected");
        $thing->addAttribute("v", "EInt")->annotate("A", ["k" => "v"])->annotate("B", ["x" => "1", "y" => "z"]);
        $thing->addCommentLine("References");
        $thing->addReference("s", "Thing");
        $thing->addReference("r1", "Thing");
        $thing->addReference("r2", "Thing", CdmlValue::map("name"), "=>")->setTarget("r4");
        $thing->addReference("r3", "Thing", "", "->>")->setTarget("r10");
        $thing->addReference("r4", "Thing")->setTarget("r2");
        $thing->addReference("r5", "Thing")->setResolution("lazy");
        $thing->addReference("r6", "Thing")->setResolution("volatile");
        $thing->addReference("r7", "Thing")->setVisibility("private")->setTransient();
        $thing->addReference("r8", "Thing")->setRefines("r1")->setVisibility("protected");
        $thing->addReference("r9", "Thing")->setValue("Thing");
        $thing->addReference("r10", "Thing", "", "=>")->setTarget("r3")->annotate("A", ["k" => "v"]);
        $thing->addReference("one", "Item", "", "=>");
        $thing->addReference("many", "Item", CdmlValue::array(), "=>");
        $thing->addCommentLine("Operations");
        $thing->addOperation("op1");
        $op2 = $thing->addOperation("op2", "EString");
        $op2->addParameter("a", "EInt");
        $op2->addParameter("b", "Thing", "", "", "->");
        $thing->addOperation("op3", "Thing", CdmlValue::optional(), "->");
        $thing->addOperation("op4", "EInt", CdmlValue::array())->setVisibility("private")->setFinal()->setStatic();
        $thing->addOperation("op5")->setAbstract();
        $thing->addOperation("op6", "EInt")->setVisibility("protected")->setFinal();
        $thing->addOperation("op7")->setVisibility("public")->setStatic();
        $op8 = $thing->addOperation("op8");
        $op8->addParameter("x", "EInt", "", "", ":", "5");
        $op8->addParameter("y", "EString", "", "", ":", CdmlValue::string("s"));
        $op8->addParameter("z", "Level", "", "", ":", "Low");
        $thing->addOperation("op9")->annotate("A", ["k" => "v"]);
        $thing->addCommentLine("Initializations");
        $thing->addAttributeInit("a", CdmlValue::string("init"));
        $thing->addAttributeInit("c", CdmlValue::list(["1", "2", "3"]));
        $thing->addAttributeInit("pt", CdmlValue::record(["x" => "1", "y" => "2"]));
        $thing->addAttributeInit("te", CdmlValue::type("Thing"));
        $thing->addAttributeInit("pts", CdmlValue::list([CdmlValue::record(["x" => "1"]), CdmlValue::record(["x" => "2"])]));
        $thing->addReferenceInit("one", CdmlValue::object("Item", ["label" => CdmlValue::string("x")],
            ["next" => CdmlValue::object("Item")]));
        $thing->addReferenceInit("many", CdmlValue::objects([
            CdmlValue::object("Item", ["label" => CdmlValue::string("y")]),
            CdmlValue::object("Item"),
        ]));
    }
}
