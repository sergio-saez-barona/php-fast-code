<?php

namespace ItiCps\Support\Code\Plain;

use ItiCps\Support\Code\Node;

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
     */
    protected function appendContents(Node $node): Node
    {
        if ($node instanceof Directory) {
            $this->setPlace($node, $node->getName());
        }

        return parent::appendContents($node);
    }

    public function dump()
    {
        $this->cwd = getcwd();

        if (!is_dir($this->name)) {
            $rc = mkdir($this->name, 0777, true);
            if (!$rc && !is_dir($this->name)) {
                throw new \Exception("Directory '{$this->name}' cannot be created in '{$this->cwd}'");
            }
            cdt_info("New directory '{$this->name}'");
        } else {
            cdt_info("Directory '{$this->name}' already exists");
        }

        chdir($this->name);

        cdt_tab_inc();

        parent::dump();

        cdt_tab_dec();

        chdir($this->cwd);
    }


}