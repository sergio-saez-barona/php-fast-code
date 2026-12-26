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

class AdaPackageSpec extends TextBlock
{
    public static array $sections = [
        "<default>" => "Public declarations",
        "private" => "Private declarations (optional)",
    ];

    protected string $name;

    public function __construct(string $name)
    {
        parent::__construct();

        $this->name = $name;

        /** @var TextBlock $privateHeader */
        $privateHeader = CodeFactory::createTextBlock();
        $privateHeader->addUntab();
        $privateHeader->addString("private");
        $privateHeader->addTab();

        /** @var TextBlock $private */
        $private = CodeFactory::createTextBlock();
        $private->setHeader($privateHeader);
        $private->setConditionalHeader(true);

        $this->setPlace($private, "private");
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function dump(): void
    {
        Buffer::put("package {$this->name} is");
        Buffer::tab();

        // public declarations
        parent::dump();

        // private section, if any
        $this->getPlace("private")->dump();

        Buffer::untab();
        Buffer::put("end {$this->name};");
    }
}
