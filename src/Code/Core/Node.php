<?php

namespace ItiCps\Code\Core;

use ItiCps\Utilities\Str;

abstract class Node
{
    protected $nodeName = "";
    protected $placeName = "";

    /** @var Block $parent */
    protected $parent = null;

    /**
     * Node constructor.
     */
    public function __construct()
    {
    }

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
    public function setNodeName(string $nodeName)
    {
        $this->nodeName = $nodeName;
    }

    /**
     * Returns the name of the node class.
     *
     * @return string
     */
    public function getNodeClassName(string $className = "") {
        if (!$className) {
            $className = get_class($this);
        }
        return basename(str_replace('\\', DIRECTORY_SEPARATOR, $className));
    }

    /**
     * @return string
     */
    public function getPlaceName()
    {
        return $this->placeName;
    }

    /**
     * @param string $placeName
     */
    public function setPlaceName($placeName)
    {
        $this->placeName = $placeName;
    }

    abstract public function dump();

    /**
     * @param $methodName
     * @param $arguments
     * @return Node|mixed|null
     *
     * @throws \Exception
     */
    public function __call($methodName, $arguments)
    {
        preg_match("/^([a-z]*)([A-Z][a-zA-Z]*)/", $methodName, $match);

        @list(, $method, $first) = $match;
        $name = Str::capsCase2Slug($first);
        switch ($method) {
            case "at":
                return $this->at($name);
                break;
            default:
                throw new \LogicException("Unexpected method '$name' on '" . __CLASS__ . "'");
        }
    }

    /**
     * @return Node
     */
    public function getParent()
    {
        return $this->parent;
    }

    /**
     * @param Node $parent
     */
    public function setParent(Block $parent)
    {
        $this->parent = $parent;
    }

}