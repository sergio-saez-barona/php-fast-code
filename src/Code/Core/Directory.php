<?php

namespace ItiCps\Code\Core;

use ItiCps\Support\Facades\Log;

class Directory extends Block
{
    private $cwd;
    private $name;

    /**
     * Directory constructor.
     * @param $name
     */
    public function __construct($name)
    {
        $this->name = $name;
    }

    /**
     * @return null
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * @param Node $node
     * @return Node
     * @throws \Exception
     */
    protected function appendContents(Node $node): Node
    {
        if ($node instanceof Directory) {
            $this->setPlace($node, $node->getName());
        }

        if (!($node instanceof Directory or $node instanceof File)) {
            throw new \LogicException("You only can add files or directories into a Directory node");
        }

        return parent::appendContents($node);
    }

    /**
     * @throws \Exception
     */
    public function dump()
    {
        $this->cwd = getcwd();

        if (!is_dir($this->name)) {
            $rc = mkdir($this->name, 0777, true);
            if (!$rc && !is_dir($this->name)) {
                throw new \Exception("Directory '{$this->name}' cannot be created in '{$this->cwd}'");
            }
            Log::info("New directory '{$this->name}'");
        } else {
            Log::info("Directory '{$this->name}' already exists");
        }

        chdir($this->name);

        Log::incTab();

        parent::dump();

        Log::decTab();

        chdir($this->cwd);
    }


}