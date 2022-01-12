<?php

namespace ItiCps\Code\PlantUML;

use ItiCps\Code\Core\File;
use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;
use ItiCps\Support\Facades\Config;

class PlantUMLFile extends File
{
    /**
     * PlantUMLFile constructor.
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

        $header->addLine("@startuml");
        $header->addNewLine();
    }

    protected function addFooter()
    {
        $footer = $this->getFooter();

        $footer->addNewLine();
        $footer->addLine("@enduml");
    }
}