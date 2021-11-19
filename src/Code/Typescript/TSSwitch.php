<?php

namespace ItiCps\Code\Typescript;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\Node;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\Facades\CodeFactory;


class TSSwitch extends TextBlock
{
    public static $sections = [
        "default" => "Default case (optional)"
    ];

    private $expression;

    /**
     * TSSwitch constructor.
     * @param $expression
     */
    public function __construct($expression)
    {
        parent::__construct();

        $this->allow(TSCase::class);

        $this->expression = $expression;

        /** @var TextBlock $defaultHeader */
        $defaultHeader = CodeFactory::createTextBlock();
        $defaultHeader->addUntab();
        $defaultHeader->addString("default:");
        $defaultHeader->addTab();

        /** @var TextBlock $default */
        $default = CodeFactory::createTextBlock();
        $default->setHeader($defaultHeader);
        $default->setConditionalHeader(true);

        $this->setPlace($default, "default");
    }

    /**
     * @param null $expression
     * @return TSSwitch
     */
    public function setExpression($expression): TSSwitch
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
}