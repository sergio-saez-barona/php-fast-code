<?php
/*
 * php-fast-code
 * @file: Test1.php
 * @author: ssaez
 */

namespace ItiCps\Test\Code\Core;

use ItiCps\Code\Facades\Code;
use ItiCps\Code\Facades\Factory;

class Test1 extends \ItiCps\Test\Code\Support\Test
{
    protected $description = "Test basic core language capabilities";

    public function run()
    {
        $dirpath = sys_get_temp_dir() . "/fast-code-" . (basename(__FILE__, ".php"));

        Code::setCurrentLanguage("core");

        $dir = Factory::create("directory", $dirpath);
    }

}