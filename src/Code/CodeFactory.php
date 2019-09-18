<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 14/11/18
 * Time: 12:35
 */

namespace ItiCps\Code;


use ItiCps\Code\Contracts\FactoryInterface;

class CodeFactory implements FactoryInterface
{
    private $lang;
    private $repository = [];

    /**
     * CodeFactory constructor.
     */
    public function __construct($lang, array $repository)
    {
        $this->setLang($lang);
        $this->repository = $repository;
    }

    /**
     * @return mixed
     */
    public function getLang(): string
    {
        return $this->lang;
    }

    /**
     * @param string $lang
     */
    private function setLang(string $lang)
    {
        $this->lang = $lang;
    }

    public function create(string $nodeName, $arguments): Node
    {
        if (!array_key_exists($nodeName, $this->repository)) {
            throw new \LogicException("Node '$nodeName' does not exist in language '{$this->lang}'");
        }
        $className = $this->repository[$nodeName];

        $node = new $className(...$arguments);
        $node->setNodeName($nodeName);

        return $node;
    }
}