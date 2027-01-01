<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Test\Core;

use Ssaezba\PhpFastCode\Core\Directory;
use Ssaezba\PhpFastCode\Core\View;
use Ssaezba\PhpFastCode\Facades\Code;
use Ssaezba\PhpFastCode\Facades\CodeFactory;

class Test1 extends \Ssaezba\PhpFastCode\Test\Support\Test
{
    protected $description = "Test basic core language capabilities";

    public function run()
    {
        $lang = "core";

        $dirpath = sys_get_temp_dir() . "/fast-code-{$lang}-" . (basename(__FILE__, ".php"));

        Code::setCurrentLanguage($lang);

        /** @var Directory $root */
        $root = CodeFactory::create("directory", $dirpath);

        $view = new View();

        $cfile = $root->addDirectory("src")
            ->addFile("test1", "c");
        $view->link($cfile, "c");

        $hfile = $root->addDirectory("include")
            ->addFile("test1", "h")->as("f2");
        $view->link($hfile, "h");

        // Testing direct text
        $cfile->addText("Esto es una prueba");
        $cfile->addNewLine();
        $cfile->addString("Otra línea de prueba"); // Same behaviour than Text
        $cfile->addEmptyLine(); // Same behaviour than NewLine

        $cfile->addText("Texto al nivel normal");
        $cfile->addTab();
        $cfile->addText("Texto indentado");

        $cfile->addTab();
        $cfile->addText("Texto más indentado");
        $cfile->addUntab();

        $cfile->addUntab();
        $cfile->addNewLine();


        // Testing path names
        $root->at("include.f2")->addText("Más pruebas y más");

        // Testing the view
        $view->at("c")->addText("Texto añadido desde la vista al fichero C");
        $view->at("h")->addText("Texto añadido desde la vista al fichero H");

        $root->dump();

        echo "\nTree:\n";
        system("tree {$dirpath}");
    }

}