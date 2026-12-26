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
 * Date: 17/11/17
 * Time: 17:57
 */

namespace Ssaezba\PhpFastCode\Php;

use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

class PhpConst extends Text
{
    use VisibilityTrait;

    private string $name;
    private string $value;

    public function __construct(string $name, string $value, bool $uppercase = false, bool $isString = false)
    {
        $this->name = ($uppercase) ? strtoupper($name) : $name;
        $this->value = ($isString) ? "'{$value}'" : $value;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function dump(): void
    {
        $prefix = (!empty($this->getVisibility())) ?  "{$this->getVisibility()} " : "";

        Buffer::put("{$prefix}const {$this->name} = {$this->value};");
    }


}