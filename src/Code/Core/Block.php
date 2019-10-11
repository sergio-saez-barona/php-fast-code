<?php
/*
 * php-fast-code
 * @file: Block.php
 * @author: ssaez
 */

namespace ItiCps\Code\Core;

use ItiCps\Code\Contracts\PlaceHolderInterface;
use ItiCps\Code\Facades\Factory;
use ItiCps\Utilities\Str;

abstract class Block extends Node implements PlaceHolderInterface
{
    private $contents = [];
    private $allow = [];

    // TRAITS
    use PlaceHolderTrait;

    public function add($node, ...$arguments): Node
    {
        if (is_string($node)) {
            // $node is the name of the Node
            return $this->appendNode($node, $arguments);
        } elseif ($node instanceof Node && count($arguments) == 0) {
            // $node is already a Node, so no arguments are expected
            return $this->appendContents($node);
        } else {
            throw new \LogicException("Invalid invocation to add method");
        }
    }

    protected function prependNode($name, $arguments): Node
    {
        $node = Factory::create($name, ...$arguments);

        return $this->prependContents($node);
    }

    protected function appendNode($name, $arguments): Node
    {
        $node = Factory::create($name, ...$arguments);

        return $this->appendContents($node);
    }

    protected function allow(...$classes)
    {
        $this->allow += $classes;
    }

    private function checkContent(Node $node) {
        if (count($this->allow) > 0) {
            $allowed = false;
            foreach ($this->allow as $className) {
                if (is_a($node, $className)) {
                    $allowed = true;
                    break;
                }
            }

            if (!$allowed) {
                $current = basename(str_replace('\\', DIRECTORY_SEPARATOR, get_class($node)));
                $container = basename(str_replace('\\', DIRECTORY_SEPARATOR, get_class()));
                throw new \LogicException("Nodes of type '$current' are not allowed in '$container' nodes");
            }
        }
    }

    /**
     * @param Node $node
     * @return Node
     */
    protected function prependContents(Node $node): Node
    {
        $this->checkContent($node);

        array_unshift($this->contents, $node);
        $node->setParent($this);

        return $node;
    }

    /**
     * @param Node $node
     * @return Node
     */
    protected function appendContents(Node $node): Node
    {
        $this->checkContent($node);

        array_push($this->contents, $node);
        $node->setParent($this);

        return $node;
    }

    public function dump()
    {
        $this->preDump();
        foreach ($this->contents as $item) {
            $this->dumpNode($item);
        }
        $this->postDump();
    }

    protected function postDump()
    {
    }

    protected function preDump()
    {
    }

    protected function dumpNode(Node $node)
    {
        if (is_null($node))
            return;

        $node->dump();
    }

    public function hasContents(): bool
    {
        return (count($this->contents) > 0);
    }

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
            case "add":
            case "append":
                return $this->appendNode($name, $arguments);
                break;
            case "prepend":
                return $this->prependNode($name, $arguments);
                break;
            default:
                parent::__call($methodName, $arguments);
        }
    }

}