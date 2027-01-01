<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Core;

use Ssaezba\PhpFastCode\Contracts\PlaceHolderInterface;
use Ssaezba\PhpFastCode\Facades\CodeFactory;
use Ssaezba\AppSupport\Support\Facades\Log;
use Ssaezba\AppSupport\Utilities\Str;

class Block extends Node implements PlaceHolderInterface
{
    private array $contents = [];
    private array $allowedClasses = [];

    // TRAITS

    use PlaceHolderTrait;

    /**
     * @param Node $node
     * @param array $allowedClasses
     * @return bool
     */
    public function isAllowed(Node $node, array $allowedClasses): bool
    {
        $allowed = true;
        if (!empty($allowedClasses)) {
            if (get_class($node) == Block::class) {
                // Block is only a container,
                //   so check if the contents are allowed
                /** @var Node $child */
                foreach ($node->getContents() as $child) {
                    $allowed = $node->isAllowed($child, $allowedClasses);
                    if (!$allowed) {
                        Log::error("Child node of type '{$child->getNodeClassName()}' is not allowed!");
                        break;
                    }
                }
            } else {
                // Check if this node is allowed
                $allowed = false;
                foreach ($allowedClasses as $className) {
                    if (is_a($node, $className)) {
                        $allowed = true;
                        break;
                    }
                }
            }
        }
        return $allowed;
    }

    protected function allow(...$classes): void
    {
        $this->allowedClasses = $classes;
    }

    private function checkContent(Node $node): void
    {
        if (!empty($this->allowedClasses)) {
            $allowed = $this->isAllowed($node, $this->allowedClasses);

            if (!$allowed) {
                $current = $node->getNodeClassName();
                $container = $this->getNodeClassName();
                Log::critical("Nodes of type '{$current}' are not allowed in '{$container}' nodes");
            }
        }
    }

    /**
     * Returns the names of the node classes that are allowed.
     * An empty array means any node is allowed.
     */
    public function getAllowInfo(): array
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

        $this->contents[] = $node;
        $node->setParent($this);

        return $node;
    }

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

    /**
     * @param string $name
     * @param string $doc = ""
     * @return $this
     * @throws \Exception
     */
    public function as(string $name, string $doc = ""): static
    {
        if (!is_null($this->getParent())) {
            $this->getParent()->setPlace($this, $name);
            if ($doc) {
                $this->getParent()->setPlaceDoc($name, $doc);
            }
        } else {
            throw new \LogicException("Trying to set a new name '$name' to node without a parent block");
        }

        return $this;
    }

    public function dump(): void
    {
        foreach ($this->contents as $item) {
            $this->dumpNode($item);
        }
    }

    protected function dumpNode($node): void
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
    public function getContents(): array
    {
        return $this->contents;
    }

    public function setContents(array $contents): void
    {
        $this->contents = $contents;
    }

    protected function preDump() : void
    {
    }

    protected function postDump() : void
    {
    }

    public function hasContents(): bool
    {
        return (!empty($this->contents));
    }

    /**
     * @param $methodName
     * @param $arguments
     * @return Node
     */
    public function __call($methodName, $arguments): Node
    {
        preg_match("/^([a-z]*)([A-Z][a-zA-Z]*)/", $methodName, $match);

        @list(, $method, $first) = $match;
        $name = Str::capsCase2Slug($first);

        switch ($method) {
            case "add":
            case "append":
                return $this->appendNode($name, $arguments);
            case "prepend":
                return $this->prependNode($name, $arguments);
            default:
                Log::error("Unexpected operation '$methodName' in '". get_class($this) ."'");
                debug_print_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);
                Log::critical("Implementation error!");
                exit();
        }
    }

}