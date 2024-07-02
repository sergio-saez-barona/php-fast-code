<?php

namespace ItiCps\Code;

use ItiCps\Code\Contracts\CodeFactoryInterface;
use ItiCps\Code\Core\Node;
use ItiCps\Support\Facades\Log;
use ItiCps\Utilities\Str;

class CodeFactory implements CodeFactoryInterface
{
    private string $lang;
    private array $repository;

    /**
     * CodeFactory constructor.
     * @param string $lang
     * @param array $repository
     */
    public function __construct(string $lang, array $repository)
    {
        $this->lang = $lang;
        $this->repository = $repository;
    }

    /**
     * @return mixed
     */
    public function getLang(): string
    {
        return $this->lang;
    }

    public function addConstruct(string $name, string $className): void
    {
        $this->repository[$name] = $className;
    }

    public function getConstructs(): array
    {
        return $this->repository;
    }

    public function create(string $nodeName, ...$arguments): Node
    {
        if (!array_key_exists($nodeName, $this->repository)) {
            throw new \LogicException("Node '$nodeName' does not exist in language '{$this->lang}'");
        }
        $className = $this->repository[$nodeName];

        /** @var Node $node */
        $node = new $className(...$arguments);
        $node->setNodeName($nodeName);

        return $node;
    }

    /**
     * @param $methodName
     * @param $arguments
     * @return Node|null
     */
    public function __call($methodName, $arguments)
    {
        preg_match("/^([a-z]*)([A-Z][a-zA-Z]*)/", $methodName, $match);

        @list(, $method, $first) = $match;
        $name = Str::capsCase2Slug($first);
        switch ($method) {
            case "create":
                return $this->create($name, ...$arguments);
                break;
            default:
                Log::critical("Unexpected method '$name' on '" . get_class($this) . "'");
                exit();
        }
    }
}