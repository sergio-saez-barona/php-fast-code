<?php

namespace ItiCps\Code\Plain;

use ItiCps\Code\Node;
use ItiCps\Support\Facades\Log;

class Directory extends Node
{
    private $cwd;
    private $name;

    /**
     * Directory constructor.
     * @param $name
     */
    public function __construct($name)
    {
        parent::__construct();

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