<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 25/05/18
 * Time: 10:29
 */

namespace ItiCps\Support\Code\Typescript;


use ItiCps\Model\Classifier;
use ItiCps\Model\Package;
use ItiCps\Support\Str;

class TSImport extends TSBlock
{
    private $currentClassifier;
    private $requiredPackage;
    private $typeName;
    private $typeFilename;

    /**
     * TSImport constructor.
     * @param $currentClassifier
     * @param $requiredClassifier
     */
    public function __construct(Classifier $currentClassifier, Package $requiredPackage,
                                string $typeName, string $typeFilename = null)
    {
        parent::__construct();

        $this->currentClassifier = $currentClassifier;
        $this->requiredPackage = $requiredPackage;
        $this->typeName = $typeName;
        $this->typeFilename = $typeFilename;
    }

    public function dump()
    {
        $typeName = Str::studly(Str::separateCapsCase($this->typeName));

        if (is_null($this->typeFilename)) {
            $this->typeFilename = Str::kebab(Str::separateCapsCase($this->typeName));
        }

        if ($this->currentClassifier->getPackage()->getName() == $this->requiredPackage->getName()) {
            $path = "./{$this->typeFilename}";
        } elseif ($this->requiredPackage->getModuleName() == "" ||
            $this->requiredPackage->getModuleName() == $this->currentClassifier->getPackage()->getModuleName()) {

            $packageFilename = Str::kebab(Str::separateCapsCase($this->requiredPackage->getName()));
            $path = "../{$packageFilename}/{$this->typeFilename}";
        } else {
            $path = "a2k-" . Str::kebab($this->requiredPackage->getModuleName());
        }

        $this->put("import {{$typeName}} from '$path';");
    }


}