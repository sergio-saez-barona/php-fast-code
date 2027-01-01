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
class CommentsTest extends CdmlTestCase
{
    public function testLanguageIsRegistered(): void
    {
        $this->assertContains("cdml", array_keys(\Ssaezba\PhpFastCode\Facades\Code::getLanguages()));
    }

    public function testCommentLine(): void
    {
        $this->assertSame("// A line\n", $this->render($this->node("comment-line", "  A line ")));
    }

    public function testCommentBlock(): void
    {
        $block = $this->node("comment-block", "First");
        $block->addLine("Second\nThird");
        $block->addString("");
        $this->assertSame("/*\n * First\n * Second\n * Third\n *\n */\n", $this->render($block));
    }

    public function testDocCommentBlock(): void
    {
        $block = $this->node("comment-block", "Text", true);
        $this->assertSame("/**\n * Text\n */\n", $this->render($block));
    }

    public function testDocOfAnElement(): void
    {
        $class = $this->node("class", "A");
        $class->setDoc("One line");
        $this->assertSame("/** One line */\nclass A;\n", $this->render($class));
        $class->setDoc("First\n\nThird");
        $this->assertSame("/**\n * First\n *\n * Third\n */\nclass A;\n", $this->render($class));
    }
}
