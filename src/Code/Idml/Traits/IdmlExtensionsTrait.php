<?php


namespace Ssaezba\PhpFastCode\Idml\Traits;


use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Idml\IdmlExtensionDetails;

trait IdmlExtensionsTrait
{
    /** @var array $extensions */
    protected $extensions = [];

    public function addExtension(IdmlExtensionDetails $extension) {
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