<?php
/*
 * php-fast-code
 * @file: PlantUMLLangSupport.php
 * @author: ssaez
 */

namespace ItiCps\Code\PlantUML;


use ItiCps\Code\Facades\Code;

class PlantUMLLangSupport
{
    private $constructs = [
        "file" => \ItiCps\Code\PlantUML\PlantUMLFile::class,

        "class" => \ItiCps\Code\PlantUML\PlantUMLClass::class,
        "enum" => \ItiCps\Code\PlantUML\PlantUMLEnum::class,
        "field" => \ItiCps\Code\PlantUML\PlantUMLField::class,

        "method" => \ItiCps\Code\PlantUML\PlantUMLMethod::class,
        "parameter" => \ItiCps\Code\PlantUML\PlantUMLParameter::class,

        "extension" => \ItiCps\Code\PlantUML\PlantUMLExtension::class,
        "composition" => \ItiCps\Code\PlantUML\PlantUMLComposition::class,
        "aggregation" => \ItiCps\Code\PlantUML\PlantUMLAggregation::class,
        "sentence" => \ItiCps\Code\PlantUML\PlantUMLSentence::class,
    ];

    public function __construct()
    {
        Code::addLanguage("plantuml", $this->constructs);
    }

}