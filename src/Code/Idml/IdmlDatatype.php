<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Idml;

use Ssaezba\PhpFastCode\Core\NewLine;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Idml\Traits\IdmlFlagsTrait;

class IdmlDatatype extends IdmlModelElement
{
    use IdmlFlagsTrait;

    public function __construct(string $name)
    {
        parent::__construct($name);

        $this->allow(IdmlAttributeMember::class, IdmlOperationMember::class, NewLine::class);
    }

    public function dump(): void
    {
        Buffer::put("datatype {$this->name}", false);
        $this->dumpFlags();
        $this->dumpExtensions();

        Buffer::tab();

        parent::dump();

        Buffer::untab();
        Buffer::emptyline();
    }

}