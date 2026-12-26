<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Java;

use Ssaezba\PhpFastCode\C\CFile;

class JavaFile extends CFile
{
    private string $namespace;

    public function __construct(string $filename, string $namespace = "", string $brief = "", bool $allowDate = true, bool $allowNote = true)
    {
        $this->namespace = $namespace;

        parent::__construct($filename, "java", $brief, $allowDate, $allowNote);
    }

    protected function addHeader(): void
    {
        parent::addHeader();

        $header = $this->getHeader();

        if (!empty($this->namespace)) {
            $header->addText("package {$this->namespace};");
            $header->addNewLine();
        }
    }

}