<?php

namespace ItiCps\Code\PlantUml;

use ItiCps\Code\Core\File;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;
use AppSupport\Support\Facades\Config;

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