<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Core;

use Ssaezba\AppSupport\Support\Facades\Log;

class Directory extends Block
{
    private string $name;

    /**
     * Directory constructor.
     * @param string $name
     */
    public function __construct(string $name)
    {
        $this->allow(File::class, Directory::class);

        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function dump(): void
    {
        $cwd = getcwd();

        if (!is_dir($this->name)) {
            $rc = mkdir($this->name, 0777, true);
            if (!$rc && !is_dir($this->name)) {
                Log::critical("Directory '{$this->name}' cannot be created in '{$cwd}'");
            }
            Log::info("New directory '{$this->name}'");
        } else {
            Log::info("Directory '{$this->name}' already exists");
        }

        chdir($this->name);

        Log::incTab();

        parent::dump();

        Log::decTab();

        chdir($cwd);
    }

    public function setParent(Node $parent): void
    {
        parent::setParent($parent);

        // Register the directory as a place in its parent directory using its basename
        /** @var Directory $parent */
        $parent->setPlace($this, $this->getName());
    }


}