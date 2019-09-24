<?php

namespace ItiCps\Code\Core;

use ItiCps\Code\Contracts\PlaceHolderInterface;
use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\Facades\Factory;
use ItiCps\Utilities\Str;

abstract class Node
{
    protected $nodeName = "";

    private $placeName = "";
    /** @var Block $parent */
    private $parent = null;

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

    /**
     * @param string $name
     * @return $this
     * @throws \Exception
     */
    public function as(string $name)
    {
        if (!is_null($this->parent)) {
            $this->parent->setPlace($this, $name);
        } else {
            throw new \LogicException("Trying to set a new name '$name' to node without a parent block");
        }

        return $this;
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
    public function setParent(Node $parent)
    {
        $this->parent = $parent;
    }

}