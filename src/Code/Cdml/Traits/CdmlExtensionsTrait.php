<?php


namespace Ssaezba\PhpFastCode\Cdml\Traits;


use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Cdml\CdmlExtensionDetails;

trait CdmlExtensionsTrait
{
    /** @var array $extensions */
    protected $extensions = [];

    public function addExtension(CdmlExtensionDetails $extension) {
        $this->extensions[] = $extension;
    }

    public function dumpExtensions() {
        if (count($this->extensions) > 0) {
            Buffer::tab();
            foreach ($this->extensions as $extension) {
                $extension->dump();
            }
            Buffer::untab();
        }
    }
}