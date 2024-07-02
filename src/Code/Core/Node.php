<?php

namespace ItiCps\Code\Core;

use ItiCps\Utilities\Str;

abstract class Node
{
    protected string $nodeName = "";
    protected string $placeName = "";

    protected ?Block $parent = null;

    /**
     * @return string
     */
    public function getNodeName(): string
    {
        return $this->nodeName;
    }

    /**
     * @param string $nodeName
     */
    public function setNodeName(string $nodeName): void
    {
        $this->nodeName = $nodeName;
    }

    /**
     * Returns the name of the node class.
     *
     * @param string $className
     * @return string
     */
    public function getNodeClassName(string $className = ""): string
    {
        if (!$className) {
            $className = get_class($this);
        }
        return basename(str_replace('\\', DIRECTORY_SEPARATOR, $className));
    }

    /**
     * @return string
     */
    public function getPlaceName(): string
    {
        return $this->placeName;
    }

    /**
     * @param string $placeName
     */
    public function setPlaceName(string $placeName): void
    {
        $this->placeName = $placeName;
    }

    /**
     * @return Block|null
     */
    public function getParent(): ?Block
    {
        return $this->parent;
    }

    /**
     * @param Block $parent
     */
    public function setParent(Block $parent): void
    {
        $this->parent = $parent;
    }

    abstract public function dump(): void;

}