<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 6/10/17
 * Time: 12:39
 */

namespace ItiCps\Code\Typescript;

use ItiCps\Code\Facades\Buffer;

class TSAttribute extends TSStructuralFeature
{
    public function dump()
    {
        $comment = $this->formatArityComment();

        $typeStr = $this->getTypeName();

        if ($this->getArity() != self::MANY) {
            Buffer::put("{$this->getName()}: {$typeStr}; $comment");
        } else {
            Buffer::put("{$this->getName()}: Array<{$typeStr}>; $comment");
        }
    }
}