<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 14/11/18
 * Time: 12:35
 */

namespace ItiCps\Code;

use ItiCps\Code\Contracts\FactoryInterface;
use ItiCps\Code\Core\Node;
use ItiCps\Utilities\Str;

class CodeFactory implements FactoryInterface
{
    private $lang;
    private $repository = [];

    /**
     * CodeFactory constructor.
     * @param $lang
     * @param array $repository
     */
    public function __construct($lang, array $repository)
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

    public function addConstruct(string $name, string $className)
    {
        $this->repository[$name] = $className;
    }

    public function getConstructs(): array {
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
            case "create":
                return $this->create($name, ...$arguments);
                break;
            default:
                throw new \LogicException("Unexpected method '$name' on '" . __CLASS__ . "'");
        }
    }
}