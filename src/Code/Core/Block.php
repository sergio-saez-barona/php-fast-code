<?php
/*
 * php-fast-code
 * @file: Block.php
 * @author: ssaez
 */

namespace ItiCps\Code\Core;

use ItiCps\Code\Contracts\PlaceHolderInterface;
use ItiCps\Code\Facades\CodeFactory;
use ItiCps\Utilities\Str;

abstract class Block extends Node implements PlaceHolderInterface
{
    private $contents = [];
    private $allowedClasses = [];

    // TRAITS
    use PlaceHolderTrait;

    public function prepend(string $name, ...$arguments): Node
    {
        return $this->prependNode($name, $arguments);
    }

    protected function prependNode(string $name, $arguments): Node
    {
        $node = CodeFactory::create($name, ...$arguments);

        return $this->prependContents($node);
    }

    /**
     * @param Node $node
     * @return Node
     */
    public function prependContents(Node $node): Node
    {
        $this->checkContent($node);

        array_unshift($this->contents, $node);
        $node->setParent($this);

        return $node;
    }

    private function checkContent(Node $node)
    {
        if (count($this->allowedClasses) > 0) {
            $allowed = false;
            foreach ($this->allowedClasses as $className) {
                if (is_a($node, $className)) {
                    $allowed = true;
                    break;
                }
            }

            if (!$allowed) {
                $current = $node->getNodeClassName();
                $container = $this->getNodeClassName();
                throw new \LogicException("Nodes of type '{$current}' are not allowed in '{$container}' nodes");
            }
        }
    }

    /**
     * Returns the names of the node classes that are allowed.
     * An empty array means any node is allowed.
     */
    public function getAllowInfo()
    {
        $info = [];
        foreach ($this->allowedClasses as $className) {
            $info[] = $this->getNodeClassName($className);
        }
        return $info;
    }

    public function append(string $name, ...$arguments): Node
    {
        return $this->appendNode($name, $arguments);
    }

    protected function appendNode(string $name, $arguments): Node
    {
        $node = CodeFactory::create($name, ...$arguments);

        return $this->appendContents($node);
    }

    /**
     * @param Node $node
     * @return Node
     */
    public function appendContents(Node $node): Node
    {
        $this->checkContent($node);

        array_push($this->contents, $node);
        $node->setParent($this);

        return $node;
    }

    /**
     * @param string $name
     * @param string $doc = ""
     * @return $this
     * @throws \Exception
     */
    public function as(string $name, string $doc = "")
    {
        if (!is_null($this->parent)) {
            $this->parent->setPlace($this, $name);
            if ($doc) {
                $this->parent->setPlaceDoc($name, $doc);
            }
        } else {
            throw new \LogicException("Trying to set a new name '$name' to node without a parent block");
        }

        return $this;
    }

    public function dump()
    {
        foreach ($this->contents as $item) {
            $this->dumpNode($item);
        }
    }

    public function toString(): string
    {
        ob_start();
        $this->dump();
        return ob_get_clean();
    }

    protected function dumpNode($node)
    {
        if (is_null($node))
            return;

        if ($node instanceof Block) {
            $node->preDump();
        }

        /** @var Node $node */
        $node->dump();

        if ($node instanceof Block) {
            $node->postDump();
        }
    }

    /**
     * @return array
     */
    protected function getContents(): array
    {
        return $this->contents;
    }

    protected function preDump()
    {
    }

    protected function postDump()
    {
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

    protected function allow(...$classes)
    {
        $this->allowedClasses = $classes;
    }

}