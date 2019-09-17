<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 6/10/17
 * Time: 12:44
 */

namespace ItiCps\Support\Code\Typescript;


class TSReference extends TSStructuralFeature
{
    private $containment = false;
    private $map = false;
    private $mapKey = "eId";

    /**
     * @return bool
     */
    public function isContainment()
    {
        return $this->containment;
    }

    /**
     * @param bool $containment
     */
    public function setContainment($containment)
    {
        $this->containment = $containment;
    }

    /**
     * @return bool
     */
    public function isMap()
    {
        return $this->map;
    }

    /**
     * @param bool $map
     */
    public function setMap($map)
    {
        $this->map = $map;
    }

    /**
     * @return string
     */
    public function getMapKey()
    {
        return $this->mapKey;
    }

    /**
     * @param string $mapKey
     */
    public function setMapKey($mapKey)
    {
        $this->mapKey = $mapKey;
    }

    // BLOCK METHODS
    public function dump()
    {
        $comment = $this->formatArityComment();

        if ($this->isContainment()) {
            $typeStr = $this->getTypeName();
        } else {
            $typeStr = "string";
            $comment .= " <ref> {$this->getTypeName()}";
        }

        if ($this->getArity() != self::MANY) {
            $this->put("{$this->getName()}: {$typeStr}; $comment");
        } else {
            if ($this->isMap()) {
                $comment = "// MAP indexedBy {$this->getMapKey()}";
                $this->put("{$this->getName()}: {[key: string]: {$typeStr}}; $comment");
            } else {
                $this->put("{$this->getName()}: Array<{$typeStr}>; $comment");
            }
        }
    }
}