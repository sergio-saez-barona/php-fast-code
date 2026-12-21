<?php
/*
 * php-fast-code
 * @file: PlantUmlLangSupport.php
 * @author: ssaez
 */

namespace Ssaezba\PhpFastCode\PlantUml;

use Ssaezba\PhpFastCode\Facades\Code;

class PlantUmlLangSupport
{
    private $constructs = [
        "file" => \Ssaezba\PhpFastCode\PlantUml\PlantUmlFile::class,

        "class" => \Ssaezba\PhpFastCode\PlantUml\PlantUmlClass::class,
        "enum" => \Ssaezba\PhpFastCode\PlantUml\PlantUmlEnum::class,
        "field" => \Ssaezba\PhpFastCode\PlantUml\PlantUmlField::class,

        "method" => \Ssaezba\PhpFastCode\PlantUml\PlantUmlMethod::class,
        "parameter" => \Ssaezba\PhpFastCode\PlantUml\PlantUmlParameter::class,

        "link" => \Ssaezba\PhpFastCode\PlantUml\PlantUmlLink::class,
        "extension" => \Ssaezba\PhpFastCode\PlantUml\PlantUmlExtension::class,
        "composition" => \Ssaezba\PhpFastCode\PlantUml\PlantUmlComposition::class,
        "aggregation" => \Ssaezba\PhpFastCode\PlantUml\PlantUmlAggregation::class,
        "sentence" => \Ssaezba\PhpFastCode\PlantUml\PlantUmlSentence::class,
    ];

    public function __construct()
    {
        Code::addLanguage("plantuml", $this->constructs);
    }

}