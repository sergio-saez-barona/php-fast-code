<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Idml;

use Ssaezba\PhpFastCode\Facades\Buffer;

class IdmlObjectValue extends IdmlDatatypeValue
{
    private string $type;

    public function __construct(string $type)
    {
        parent::__construct();

        $this->type = $type;

        $this->allow(IdmlAttributeInitialization::class, IdmlReferenceInitialization::class);
    }

    public function dump(): void
    {
        Buffer::put("{$this->type} ", false);
        parent::dump();
    }

}