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
 * Time: 18:18
 */

namespace Ssaezba\PhpFastCode\Php;

use Ssaezba\PhpFastCode\Facades\Buffer;

class PhpMethod extends PhpFunction
{
    use VisibilityTrait;

    private string $prefix = "";
    private bool $static = false;
    private bool $final = false;
    private bool $abstract = false;

    /**
     * @param string $prefix
     * @return static
     */
    public function setPrefix(string $prefix): static
    {
        $this->prefix = $prefix;

        return $this;
    }

    public function setStatic(bool $static): static
    {
        $this->static = $static;
        return $this;
    }


    public function setFinal(bool $final): static
    {
        $this->final = $final;
        return $this;
    }

    public function setAbstract(bool $abstract): static
    {
        $this->abstract = $abstract;
        $this->hasBody = !$abstract;
        return $this;
    }

    public function dump(): void
    {
        if ($this->final) {
            Buffer::put("final ", false);
        } elseif ($this->abstract) {
            Buffer::put("abstract ", false);
        }

        if (!empty($this->getVisibility())) {
            Buffer::put("{$this->getVisibility()} ", false);
        }

        if ($this->static) {
            Buffer::put("static ", false);
        } elseif (!empty($this->prefix)) {
            Buffer::put("{$this->prefix} ", false);
        }

        parent::dump();
    }

}