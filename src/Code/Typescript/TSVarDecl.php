<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:10
 */

namespace ItiCps\Code\Typescript;

use ItiCps\Code\Core\Expression;

class TSVarDecl extends TSSentence
{
    private $varname = "";
    private $type = "";
    private $value = "";
    private $comment = "";

    /**
     * TSVarDecl constructor.
     * @param string $varname
     * @param string $type
     * @param mixed $value
     */
    public function __construct(string $varname, string $type = "", $value = null, string $comment = "")
    {
        parent::__construct("", $comment);

        $this->varname = $varname;
        $this->type = $type;
        $this->value = $value;
    }

    /**
     * @return string
     */
    public function getVarname(): string
    {
        return $this->varname;
    }

    /**
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @param string $type
     * @return TSVarDecl
     */
    public function setType(string $type)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @param mixed $value
     * @return TSVarDecl
     */
    public function setValue(string $value)
    {
        $this->value = $value;

        return $this;
    }

    public function dump()
    {
        if ($this->type == "") {
            throw new \Exception("Variable '{$this->varname}' declaration has no type");
        }

        if (!is_null($this->value)) {
            $value = Expression::string($this->value);
            $this->setSentence("{$this->varname}: {$this->type} = {$value}");
        } else {
            $this->setSentence("{$this->varname}: {$this->type}");
        }

        parent::dump();
    }

}