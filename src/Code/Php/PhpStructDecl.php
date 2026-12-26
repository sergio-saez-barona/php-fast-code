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
 * Time: 17:10
 */

namespace Ssaezba\PhpFastCode\Php;

use Ssaezba\PhpFastCode\C\CStructDecl;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\AppSupport\Support\Facades\Log;

class PhpStructDecl extends CStructDecl
{
    use VisibilityTrait;

    /**
     * PhpStructDecl constructor.
     * @param string $name
     * @param string $type
     */
    public function __construct(string $name, $type = "")
    {
        parent::__construct($name, $type);
    }

    public function dump(): void
    {
        if ($this->type == "") {
            Log::critical("Struct '{$this->name}' declaration has no type");
        }

        if (!empty($this->getVisibility())) {
            Buffer::put("{$this->getVisibility()} ", false);
        }

        Buffer::put("{$this->type} {$this->name} = [");
        Buffer::tab();

        $len = count($this->values);
        foreach ($this->values as $value) {
            $implodedValue = $value;
            if(is_array($value)) {
                $implodedValue = implode(", ", $value);
            }
            
            Buffer::put("{$implodedValue}", false);
            if($len > 1) {
                Buffer::put(",");
            }
            else {
                Buffer::put("");
            }
            $len--;
        }

        Buffer::untab();
        Buffer::put("];");
    }
}