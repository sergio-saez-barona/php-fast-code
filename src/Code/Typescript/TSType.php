<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 6/10/17
 * Time: 12:39
 */

namespace Ssaezba\PhpFastCode\Typescript;

use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;

class TSType extends TextBlock
{
    private string $name = "";
    private bool $exported = true;
    /**
     * CppClass constructor.
     * @param string $name
     */
    public function __construct(string $name)
    {
        parent::__construct();

        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setExported(bool $exported): TSType
    {
        $this->exported = $exported;
        return $this;
    }

    public function dump(): void
    {
        $export = "";
        if ($this->exported) {
            $export = "export ";
        }

        Buffer::put("{$export}type {$this->getName()} = {");
        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::put("};");
    }

}