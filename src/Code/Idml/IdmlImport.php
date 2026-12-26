<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Idml;


use Ssaezba\PhpFastCode\Facades\Buffer;

class IdmlImport extends IdmlNamedElement
{
    private string $filename;

    /**
     * IdmlImport constructor.
     * @param string $name
     * @param string $filename
     */
    public function __construct(string $name, string $filename)
    {
        parent::__construct($name);

        $this->filename = $filename;
    }

    public function dump(): void
    {
        Buffer::put("import \"{$this->filename}\" as {$this->name}");
    }
}