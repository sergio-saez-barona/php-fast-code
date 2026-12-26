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
 * Time: 13:40
 */

namespace Ssaezba\PhpFastCode\Typescript;

use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

class TSEnum extends Text
{
    private array $literals = [];
    private string $name = "";

    /**
     * TSEnum constructor.
     * @param string $name
     */
    public function __construct(string $name)
    {
        $this->name = $name;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    public function addLiteral(string $name, string $label): void
    {
        $this->literals[$name] = $label;
    }

    public function dump(): void
    {
        Buffer::put("export enum {$this->getName()} {");

        Buffer::tab();
        foreach ($this->literals as $name => $label) {
            Buffer::put("$name = '$label',");
        }
        Buffer::untab();

        Buffer::put("}");
    }

}