<?php

namespace ItiCps\Support\Code;


class Buffer
{
    private $tabSize = 3;
    private $column = 0;

    /**
     * @return int
     */
    public function getTabSize()
    {
        return $this->tabSize;
    }

    /**
     * @param int $tabSize
     */
    public function setTabSize($tabSize)
    {
        $this->tabSize = $tabSize;
    }

    public function incColumn($inc = 1)
    {
        $this->column += $inc;
    }

    public function decColumn($dec = 1)
    {
        $this->column -= $dec;

        if ($this->column < 0) {
            $this->column = 0;
        }
    }

    protected function indent($str, $num)
    {
        $tab = str_repeat(" ", $this->tabSize * $this->column);
        $str = $tab . str_replace("\n", "\n$tab", $str);

        return $str;
    }

    public function put($input, $newline = true)
    {
        $this->write($this->indent($input, $this->column), $newline);
    }

    public function write($input, $newline = true)
    {
        echo $input . (($newline) ? "\n" : "");
    }
}