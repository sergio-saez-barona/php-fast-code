<?php


namespace ItiCps\Code\Idml\Traits;


use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\Idml\IdmlExtensionDetails;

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