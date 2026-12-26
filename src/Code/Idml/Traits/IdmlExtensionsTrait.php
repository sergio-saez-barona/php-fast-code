<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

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