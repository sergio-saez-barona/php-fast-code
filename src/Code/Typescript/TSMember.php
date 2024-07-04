<?php

namespace ItiCps\Code\Typescript;

use ItiCps\Code\Core\Expression;

class TSMember extends TSVarDecl
{
    /**
     * TSMember constructor.
     * @param string $name
     * @param string $type
     * @param Expression|string $value
     * @param string $comment
     */
    public function __construct(string $name, string $type, Expression|string $value = "", string $comment = "")
    {
        parent::__construct($name, $type, $value, $comment);
    }
}