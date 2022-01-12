<?php
/*
 * php-fast-code
 * @file: PlantUmlLangSupport.php
 * @author: ssaez
 */

namespace ItiCps\Code\PlantUml;

use ItiCps\Code\Facades\Code;

class PlantUmlLangSupport
{
    private $constructs = [
        "file" => \ItiCps\Code\PlantUml\PlantUmlFile::class,

        "class" => \ItiCps\Code\PlantUml\PlantUmlClass::class,
        "enum" => \ItiCps\Code\PlantUml\PlantUmlEnum::class,
        "field" => \ItiCps\Code\PlantUml\PlantUmlField::class,

        "method" => \ItiCps\Code\PlantUml\PlantUmlMethod::class,
        "parameter" => \ItiCps\Code\PlantUml\PlantUmlParameter::class,

        "link" => \ItiCps\Code\PlantUml\PlantUmlLink::class,
        "extension" => \ItiCps\Code\PlantUml\PlantUmlExtension::class,
        "composition" => \ItiCps\Code\PlantUml\PlantUmlComposition::class,
        "aggregation" => \ItiCps\Code\PlantUml\PlantUmlAggregation::class,
        "sentence" => \ItiCps\Code\PlantUml\PlantUmlSentence::class,
    ];

    public function __construct()
    {
        Code::addLanguage("plantuml", $this->constructs);
    }

}