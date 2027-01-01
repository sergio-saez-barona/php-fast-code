<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Idml;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Facades\Buffer;

class IdmlDatatypeValue extends IdmlInitializationValue
{
    public function __construct()
    {
        parent::__construct();

        $this->allow(IdmlAttributeInitialization::class);
    }

    public function dump(): void
    {
        if ($this->getContents()) {
            Buffer::put("{");
            Buffer::tab();

            $first = true;
            foreach ($this->getContents() as $member) {
                if ($first) {
                    $first = false;
                } else {
                    Buffer::put(",");
                }

                /** @var IdmlInitializationValue $member */
                $member->dump(); // No newline
            }

            Buffer::emptyline();
            Buffer::untab();
            Buffer::put("}", false);
        } else {
            Buffer::put("{}", false);
        }
    }

}