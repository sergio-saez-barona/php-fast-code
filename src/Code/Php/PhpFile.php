<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Php;

use Ssaezba\PhpFastCode\C\CFile;
use Ssaezba\PhpFastCode\Facades\Buffer;

class PhpFile extends CFile
{
    private string $namespace = "";
    /** @var string[] */
    private array $uses = [];

    public function __construct(string $filename, string $namespace = "", string $brief = "", bool $allowDate = true, bool $allowNote = true)
    {
        $this->namespace = $namespace;

        parent::__construct($filename, "php", $brief, $allowDate, $allowNote);
    }

    /**
     * @param string $namespace
     * @return static
     */
    public function setNamespace(string $namespace): static
    {
        $this->namespace = $namespace;
        return $this;
    }

    /**
     * @param string $classname
     */
    public function addUse(string $classname): void
    {
        $this->uses[$classname] = $classname;
    }

    protected function addHeader(): void
    {
        parent::addHeader();

        $header = $this->getHeader();

        $header->prependText("<?php\n");
    }

    /**
     * @return void
     */
    public function dump(): void
    {
        if ($this->namespace != "") {
            Buffer::put("namespace {$this->namespace};");
            Buffer::emptyline();
        }

        if (count($this->uses) > 0) {
            foreach ($this->uses as $use) {
                Buffer::put("use {$use};");
            }
        }

        parent::dump();
    }

}