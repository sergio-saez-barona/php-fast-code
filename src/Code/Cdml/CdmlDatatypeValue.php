<?php


namespace Ssaezba\PhpFastCode\Cdml;

use Ssaezba\PhpFastCode\Core\Expression;
use Ssaezba\PhpFastCode\Facades\Buffer;

class CdmlDatatypeValue extends CdmlInitializationValue
{
    public function __construct()
    {
        parent::__construct();

        $this->allow(CdmlAttributeInitialization::class);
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

                /** @var CdmlInitializationValue $member */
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