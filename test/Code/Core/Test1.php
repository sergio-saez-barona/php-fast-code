<?php
/*
 * php-fast-code
 * @file: Test1.php
 * @author: ssaez
 */

namespace ItiCps\Test\Code\Core;

use ItiCps\Code\Core\Directory;
use ItiCps\Code\Facades\Code;
use ItiCps\Code\Facades\Factory;

class Test1 extends \ItiCps\Test\Code\Support\Test
{
    protected $description = "Test basic core language capabilities";

    public function run()
    {
        $dirpath = sys_get_temp_dir() . "/fast-code-" . (basename(__FILE__, ".php"));

        Code::setCurrentLanguage("core");

        /** @var Directory $root */
        $root = Factory::create("directory", $dirpath);

        $cfile = $root->addDirectory("src")
            ->addFile("test1", "c");
        $root->addDirectory("include")
            ->addFile("test1", "h")->as("f2");

        $cfile->addText("Esto es una prueba");

        $root->at("h.f2")->addText("Más pruebas y más");

        $root->dump();

        echo "\nTree:\n";
        system("tree {$dirpath}");
    }

}