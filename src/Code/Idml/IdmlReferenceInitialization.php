<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Idml;

class IdmlReferenceInitialization extends IdmlMemberInitialization
{
    public function __construct(string $name, bool $firstLevel = true)
    {
        parent::__construct($name, $firstLevel);

        $this->allow(IdmlObjectValue::class, IdmlObjectList::class);
    }

    function getAssignText(): string
    {
        return "<-";
    }
}