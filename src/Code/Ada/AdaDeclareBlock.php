<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Ada;

use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Facades\CodeFactory;

/**
 * Declare block:
 *   declare
 *      -- declarations
 *   begin
 *      -- statements
 *   end;
 *
 * Optionally with a label:
 *   Label:
 *   declare
 *      ...
 *   begin
 *      ...
 *   end Label;
 */
class AdaDeclareBlock extends TextBlock
{
    public static array $sections = [
        "<default>" => "Statements in the begin..end body"
    ];

    private string $label;

    public function __construct(string $label = "")
    {
        parent::__construct();

        $this->label = $label;

        /** @var TextBlock $decls */
        $decls = CodeFactory::createTextBlock();
        $this->setPlace($decls, "decls");
    }

    public function dump(): void
    {
        if ($this->label != "") {
            Buffer::put("{$this->label}:");
        }

        Buffer::put("declare");
        Buffer::tab();

        // declarations
        $this->getPlace("decls")->dump();

        Buffer::untab();
        Buffer::put("begin");
        Buffer::tab();

        // statements
        parent::dump();

        Buffer::untab();

        $endLabel = ($this->label != "") ? " {$this->label}" : "";
        Buffer::put("end{$endLabel};");
    }
}
