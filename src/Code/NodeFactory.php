<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode;

use Ssaezba\PhpFastCode\Contracts\CodeFactoryInterface;
use Ssaezba\PhpFastCode\Core\Node;
use Ssaezba\AppSupport\Support\Facades\Log;
use Ssaezba\AppSupport\Utilities\Str;

class NodeFactory implements CodeFactoryInterface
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
     * @return Node
     */
    public function __call($methodName, $arguments): Node
    {
        preg_match("/^([a-z]*)([A-Z][a-zA-Z]*)/", $methodName, $match);

        @list(, $method, $first) = $match;
        $name = Str::capsCase2Slug($first);
        switch ($method) {
            case "create":
                return $this->create($name, ...$arguments);
            default:
                Log::critical("Unexpected method '$name' on '" . get_class($this) . "'");
                exit();
        }
    }
}