<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 6/10/17
 * Time: 16:41
 */

namespace ItiCps\Support\Code\Typescript;


class TSStructuralFeature extends TSTypedElement
{
    const OPTIONAL = 0;
    const REQUIRED = 1;
    const MANY = -1;

    private $arity = self::REQUIRED;

    /**
     * @param mixed $arity
     * @return EReference
     */
    public function setArity($arity)
    {
        $this->arity = $arity;
        return $this;
    }

    /**
     * @return int
     */
    public function getArity()
    {
        return $this->arity;
    }

    public function formatArityComment() {
        switch ($this->getArity()) {
            case TSStructuralFeature::OPTIONAL:
                $comment = "// OPT";
                break;
            case TSStructuralFeature::REQUIRED:
                $comment = "// REQ";
                break;
            case TSStructuralFeature::MANY:
                $comment = "// MANY";
                break;
        }

        return $comment;
    }
}