<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:57
 */

namespace ItiCps\Code\Php;

use ItiCps\Code\Core\Text;
use ItiCps\Code\Facades\Buffer;

class PhpConst extends Text
{
    use VisibilityTrait;

    private string $name = "";
    private string $value = "";

    public function __construct(string $name, string $value, bool $uppercase = false, bool $string = false)
    {
        parent::__construct();

        $this->name = ($uppercase) ? strtoupper($name) : $name;
        $this->value = ($string) ? "'{$value}'" : $value;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function dump(): void
    {
        $prefix = (!empty($this->getVisibility())) ?  "{$this->getVisibility()} " : "";

        Buffer::put("{$prefix}const {$this->getName()} = {$this->value};");
    }


}