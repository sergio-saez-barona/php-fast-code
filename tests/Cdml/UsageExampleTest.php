<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Tests\Cdml;
use Ssaezba\PhpFastCode\Cdml\CdmlValue;
use Ssaezba\PhpFastCode\Facades\Code;
use Ssaezba\PhpFastCode\Facades\CodeFactory;
use Ssaezba\PhpFastCode\Tests\CdmlTestCase;
/**
 * The example of doc/USAGE.md (section "CDML nodes"): change both together
 */
class UsageExampleTest extends CdmlTestCase
{
    public function testExampleOfTheDocumentation(): void
    {
        Code::setCurrentLanguage("cdml");
        $file = CodeFactory::create("file", "tasks");
        $package = $file->at("package")->addPackage("MyApp.Model");
        $priority = $package->addEnum("Priority");
        $priority->addEnumLiteral("Low", "low");
        $priority->addEnumLiteral("High", "high");
        $task = $package->addClass("Task");
        $task->setDoc("A thing to do");
        $task->addAttribute("title", "EString");
        $task->addAttribute("done", "EBoolean", "", "false")->annotate("eData", ["get" => "is"]);
        $task->addAttribute("priority", "Priority", "", "Low");
        $task->addReference("subtasks", "Task", CdmlValue::map("title"), "=>");
        $task->addOperation("isUrgent", "EBoolean");
        $expected = <<<'CDML'
package MyApp.Model {
    enum Priority {
        Low as "low",
        High as "high"
    }
    /** A thing to do */
    class Task {
        title : EString;
        done : EBoolean = false
            with eData::get = "is";
        priority : Priority = Low;
        subtasks => Task { title };
        isUrgent () : EBoolean;
    }
}
CDML;
        $text = "";
        foreach ($file->getContents() as $section) {
            $text .= $this->render($section);
        }
        $this->assertSame($expected . "\n", $text);
    }
}
