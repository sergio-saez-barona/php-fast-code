<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Idml;

class IdmlAttributeInitialization extends IdmlMemberInitialization
{
    public function __construct(string $name)
    {
        parent::__construct($name);

        $this->allow(IdmlLiteralValue::class, IdmlDatatypeValue::class, IdmlAttributeList::class);
    }

    function getAssignText(): string
    {
        return "=";
    }
}