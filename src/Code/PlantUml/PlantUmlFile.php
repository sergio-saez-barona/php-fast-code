<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\PlantUml;

use Ssaezba\PhpFastCode\Core\File;
use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\AppSupport\Support\Facades\Config;

class PlantUmlFile extends File
{
    /**
     * PlantUmlFile constructor.
     */
    public function __construct(string $name)
    {
        parent::__construct($name, "txt");

        $this->addHeader();
        $this->addFooter();
    }

    protected function addHeader()
    {
        $header = $this->getHeader();

        $header->addText("@startuml");
        $header->addNewLine();
    }

    protected function addFooter()
    {
        $footer = $this->getFooter();

        $footer->addNewLine();
        $footer->addText("@enduml");
    }
}