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
use Ssaezba\PhpFastCode\Facades\Code;
use Ssaezba\PhpFastCode\Facades\CodeFactory;

/**
 * The other languages still write what they wrote before the cdml support was added
 */
class RegressionTest extends CdmlTestCase
{
    public function testCommentsOfCAndPhp(): void
    {
        Code::setCurrentLanguage("c");
        $this->assertSame("/*\n * Text\n */\n", $this->render(CodeFactory::create("comment-block", "Text")));
        $this->assertSame("// Line\n", $this->render(CodeFactory::create("comment-line", "Line")));
        Code::setCurrentLanguage("php");
        $class = CodeFactory::create("class", "Greeter");
        $class->addMethod("greet");
        $text = $this->render($class);
        $this->assertStringContainsString("class Greeter", $text);
        $this->assertStringContainsString("function greet", $text);
    }

    public function testLanguagesCoexist(): void
    {
        $languages = array_keys(Code::getLanguages());
        foreach (["core", "cdml", "php", "c"] as $language) {
            $this->assertContains($language, $languages);
        }
        Code::setCurrentLanguage("cdml");
        $this->assertSame("class X;\n", $this->render(CodeFactory::create("class", "X")));
    }
}
