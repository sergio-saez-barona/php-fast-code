<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 6/10/17
 * Time: 12:44
 */

namespace ItiCps\Support\Code\Typescript;

use ItiCps\Support\Str;

class TSTypedElement extends TSNamedElement
{
    private $typeName;
    private $packageName;

     /**
     * @param mixed $typeName
     */
    public function setTypeName($typeName)
    {
        $this->typeName = $typeName;
    }

    /**
     * @return mixed
     */
    public function getTypeName()
    {
        return $this->typeName;
    }

    /**
     * @param mixed $packageName
     */
    public function setPackageName($packageName)
    {
        $this->packageName = $packageName;
    }

    public function formatImport($samePackage = true)
    {
        $typeFilename = Str::kebab(Str::separateCapsCase($this->typeName));
        $packageFilename = Str::kebab(Str::separateCapsCase($this->packageName));
        return "import {{$this->typeName}} from '@classes/{$packageFilename}/{$typeFilename}';";

//        if ($samePackage) {
//            return "import { {$this->typeName} } from '{$typeFilename}';";
//        } else {
//            $packageFilename = Str::kebab(Str::separateCapsCase($this->packageName));
//
//            return "import { {$this->typeName} } from '@classes/{$packageFilename}/{$typeFilename}';";
//        }
    }
}