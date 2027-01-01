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
use Ssaezba\PhpFastCode\Facades\CodeFactory;

class FileTest extends CdmlTestCase
{
    public function testImportExtensionAndPackage(): void
    {
        $file = $this->node("file", "model");
        $file->at("imports")->addImport("core-types.cdml", "Core");
        $file->at("imports")->addImport("other \"x\".cdml", "Other");
        $file->at("extensions")->addExtension("http://example.org/ext", "ext");
        $package = $file->at("package")->addPackage("A.B.C", true);
        $package->addClass("X");
        $package->addNewLine();
        $package->addClass("Y");
        $expected = <<<'CDML'
import "core-types.cdml" as Core;
import "other \"x\".cdml" as Other;
extension "http://example.org/ext" as ext;
package A.B.C is transient {
    class X;

    class Y;
}

CDML;
        $this->assertSame($expected, $this->body($file));
    }

    public function testPlainPackage(): void
    {
        $package = $this->node("package", "P");
        $package->addClass("X");
        $this->assertSame("package P {\n    class X;\n}\n", $this->render($package));
    }

    public function testFileWithoutContentsIsEmpty(): void
    {
        $this->assertSame("", $this->body($this->node("file", "empty")));
    }

    public function testFileNodeWritesTheCdmlFile(): void
    {
        $dir = sys_get_temp_dir() . "/cdml-test-" . uniqid();
        mkdir($dir);
        try {
            $root = CodeFactory::create("directory", $dir);
            $file = $root->addFile("model");
            $file->at("package")->addPackage("P")->addClass("X");
            ob_start();
            $root->dump();
            ob_end_clean();
            $this->assertFileExists("$dir/model.cdml");
            $this->assertSame("package P {\n    class X;\n}\n", file_get_contents("$dir/model.cdml"));
        } finally {
            array_map('unlink', glob("$dir/*"));
            rmdir($dir);
        }
    }

    public function testFileExtension(): void
    {
        $this->assertSame("model.txt", $this->node("file", "model", "txt")->getFilename());
    }

    private function body($file): string
    {
        $text = "";
        foreach ($file->getContents() as $section) {
            $text .= $this->render($section);
        }
        return $text;
    }
}
