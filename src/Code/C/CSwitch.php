<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 20/10/17
 * Time: 18:13
 */

namespace ItiCps\Code\C;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\Node;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\Facades\Factory;


class CSwitch extends TextBlock
{
    private $expression;

    /**
     * CSwitch constructor.
     * @param $expression
     */
    public function __construct($expression)
    {

        $this->expression = $expression;

        /** @var TextBlock $defaultHeader */
        $defaultHeader = Factory::createTextBlock();
        $defaultHeader->addUntab();
        $defaultHeader->addString("default:");
        $defaultHeader->addTab();

        /** @var TextBlock $default */
        $default = Factory::createTextBlock();
        $default->setHeader($defaultHeader, true);

        $this->setPlace($default, "default");
    }

    /**
     * @param null $expression
     * @return CSwitch
     */
    public function setExpression($expression): CSwitch
    {
        $this->expression = $expression;

        return $this;
    }

    public function dump()
    {
        $expression = Expression::string($this->expression);

        Buffer::put("switch ({$expression}) {");
        Buffer::tab(2);

        parent::dump();

        $this->getPlace("default")->dump();

        Buffer::untab(2);
        Buffer::put("}");
    }

    /**
     * @param Node $node
     * @return Node
     * @throws \Exception
     */
    protected function appendContents(Node $node): Node
    {
        if (!($node instanceof CCase)) {
            throw new \LogicException("'Switch' nodes only accept 'Case' nodes");
        }

        return parent::appendContents($node);
    }

}