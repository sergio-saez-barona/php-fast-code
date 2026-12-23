<?php


namespace Ssaezba\PhpFastCode\Cdml;


use Ssaezba\PhpFastCode\Facades\Buffer;

class CdmlAttributeList extends CdmlInitializationValue
{
    public function __construct()
    {
        parent::__construct();

        $this->allow(CdmlLiteralValue::class, CdmlDatatypeValue::class);
    }

    public function dump(): void
    {
        Buffer::put("[");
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
        Buffer::put("]", false);
    }

}