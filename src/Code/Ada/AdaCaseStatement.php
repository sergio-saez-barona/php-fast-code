<?php

namespace ItiCps\Code\Ada;

use ItiCps\Code\Core\Expression;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\Facades\CodeFactory;

/**
 * case Expression is
 *    when Choice1 => ...
 *    when Choice2 => ...
 *    when others => ...
 * end case;
 */
class AdaCaseStatement extends TextBlock
{
    public static array $sections = [
        "others" => "Default case (when others =>), optional"
    ];

    private Expression|string $expression;

    public function __construct(Expression|string $expression)
    {
        parent::__construct();

        $this->allow(AdaCase::class);

        $this->expression = $expression;

        /** @var TextBlock $othersHeader */
        $othersHeader = CodeFactory::createTextBlock();
        $othersHeader->addUntab();
        $othersHeader->addString("when others =>");
        $othersHeader->addTab();

        /** @var TextBlock $others */
        $others = CodeFactory::createTextBlock();
        $others->setHeader($othersHeader);
        $others->setConditionalHeader(true);

        $this->setPlace($others, "others");
    }

    public function dump(): void
    {
        $expression = Expression::string($this->expression);

        Buffer::put("case {$expression} is");
        Buffer::tab(2);

        parent::dump();

        $this->getPlace("others")->dump();

        Buffer::untab(2);
        Buffer::put("end case;");
    }
}
