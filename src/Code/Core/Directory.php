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
        $this->allow += [File::class, Directory::class];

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

    public function setParent(Node $parent)
    {
        parent::setParent($parent);

        // Register the directory as a place in its parent directory using its basename
        /** @var Directory $parent */
        $parent->setPlace($this, $this->getName());
    }


}