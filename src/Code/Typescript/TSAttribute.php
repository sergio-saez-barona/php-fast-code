<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 6/10/17
 * Time: 12:39
 */

namespace ItiCps\Support\Code\Typescript;


class TSAttribute extends TSStructuralFeature
{
    public function dump()
    {
        $comment = $this->formatArityComment();

        $typeStr = $this->getTypeName();

        if ($this->getArity() != self::MANY) {
            $this->put("{$this->getName()}: {$typeStr}; $comment");
        } else {
            $this->put("{$this->getName()}: Array<{$typeStr}>; $comment");
        }
    }
}