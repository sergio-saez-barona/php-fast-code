<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:10
 */

namespace ItiCps\Code\C;

use ItiCps\Code\Core\Expression;
use ItiCps\Support\Facades\Log;

class CVarDecl extends CSentence
{
    private $varname = "";
    private $type = "";
    private $value = "";

    /**
     * CVarDecl constructor.
     * @param string $varname
     * @param string $type
     * @param string|null $value
     */
    public function __construct(string $varname, string $type = "", string $value = null)
    {
        parent::__construct("");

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
     * @return CVarDecl
     */
    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @param string $value
     * @return CVarDecl
     */
    public function setValue(string $value): static
    {
        $this->value = $value;

        return $this;
    }

    public function dump(): void
    {
        if ($this->type == "") {
            Log::critical("Variable '{$this->varname}' declaration has no type");
        }

        if (!is_null($this->value)) {
            $value = Expression::string($this->value);
            $this->setSentence("{$this->type} {$this->varname} = {$value}");
        } else {
            $this->setSentence("{$this->type} {$this->varname}");
        }

        parent::dump();
    }

}