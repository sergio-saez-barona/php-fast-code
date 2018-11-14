<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 14/11/18
 * Time: 12:35
 */

namespace ItiCps\Support\Code;


class CodeFactory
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
    public function getLang()
    {
        return $this->lang;
    }

    /**
     * @param mixed $lang
     */
    private function setLang($lang)
    {
        $this->lang = $lang;
    }

    public function create($blockName, $arguments): Block
    {
        if (!array_key_exists($blockName, $this->repository)) {
            throw new \LogicException("Block '$blockName' does not exist in language '{$this->lang}'");
        }
        $classname = $this->repository[$blockName];

        return new $classname(...$arguments);
    }
}