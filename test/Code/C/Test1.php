<?php
/*
 * php-fast-code
 * @file: Test1.php
 * @author: ssaez
 */

namespace ItiCps\Test\Code\C;

use ItiCps\Code\Core\Directory;
use ItiCps\Code\Core\View;
use ItiCps\Code\Facades\Code;
use ItiCps\Code\Facades\CodeFactory;

class Test1 extends \ItiCps\Test\Code\Support\Test
{
    protected $description = "Test basic core language capabilities";

    public function run()
    {
        $lang = "c";

        $dirpath = sys_get_temp_dir() . "/fast-code-{$lang}-" . (basename(__FILE__, ".php"));

        Code::setCurrentLanguage($lang);

        /** @var Directory $root */
        $root = CodeFactory::create("directory", $dirpath);

        $view = new View();

        $cfile = $root->addDirectory("src")
            ->addCFile("test1", "c");
        $view->link($cfile, "c");

        $hfile = $root->addDirectory("include")
            ->addHFile("test1", "h")->as("f2");
        $view->link($hfile, "h");

        // Testing path names
        $root->at("include.f2")->addText("#define MACRO1 \"Más pruebas y más\"");

        // Testing the view
        $view->at("c")->addText("funcion(\"Texto añadido desde la vista al fichero C al final del fichero\");");
        $view->at("h")->addText("#define MACRO2 \"Texto añadido desde la vista al fichero H\"");

        $view->at("c.includes")->addText("// Los includes van aquí");
        $view->at("c.global-vars")->addText("// Aquí las variables globales");
        $view->at("c.local-vars")->addText("// Aquí las variables locales");
        $view->at("c.local-code")->addText("// Una función local");
        $view->at("c.global-code")->addText("// Una función local");

        $root->dump();

        echo "\nTree:\n";
        system("tree {$dirpath}");
    }

}
