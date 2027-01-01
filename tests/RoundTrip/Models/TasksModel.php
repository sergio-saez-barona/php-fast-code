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
 * Builds app-template-model/spec/model/tasks.cdml (and the variant of app-template-dsl, see $parserNode)
 */
class TasksModel
{
    /**
     * @param bool $parserNode true to build the variant of app-template-dsl, whose classes extend Input::ParserNode
     */
    public static function build(bool $parserNode = false): Node
    {
        $super = $parserNode ? "Input::ParserNode" : "";
        $file = CodeFactory::create("file", "tasks");
        if ($parserNode) {
            $file->at("imports")->addImport("parser-support.cdml", "Input");
        }
        $package = $file->at("package")->addPackage("MyApp.Model");
        $enum = $package->addEnum("Priority");
        $enum->addEnumLiteral("Low", "low");
        $enum->addEnumLiteral("Normal", "normal");
        $enum->addEnumLiteral("High", "high");
        $board = $package->addClass("Board", $super);
        $board->addReference("lists", "TaskList", CdmlValue::map("name"), "=>");
        $list = $package->addClass("TaskList", $super);
        $list->addAttribute("name", "EString");
        $list->addReference("tasks", "Task", CdmlValue::map("title"), "=>");
        $list->addOperation("countPending", "EInt");
        $task = $package->addClass("Task", $super);
        $task->addAttribute("title", "EString");
        $task->addAttribute("done", "EBoolean", "", "false")->annotate("eData", ["get" => "is"]);
        $task->addAttribute("priority", "Priority", "", "Normal");
        $task->addOperation("isUrgent", "EBoolean");
        return $file;
    }
}
