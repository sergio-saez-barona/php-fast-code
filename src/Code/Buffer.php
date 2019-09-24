<?php

namespace ItiCps\Code;


use ItiCps\Code\Contracts\BufferInterface;

class Buffer implements BufferInterface
{
    private $tabSize = 3;
    private $column = 0;

    /**
     * @return int
     */
    public function getTabSize(): int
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

    public function tab($inc = 1)
    {
        $this->column += $inc;
    }

    public function untab($dec = 1)
    {
        $this->column -= $dec;

        if ($this->column < 0) {
            $this->column = 0;
        }
    }

    protected function indent($str, $column)
    {
        $tab = str_repeat(" ", $this->tabSize * $column);
        $str = $tab . str_replace("\n", "\n$tab", $str);

        return $str;
    }

    /**
     * Writes indent text
     *
     * @param string $input
     * @param bool $newline
     */
    public function put($input, $newline = true)
    {
        $this->write($this->indent($input, $this->column), $newline);
    }

    /**
     * Writes raw text
     * @param string $input
     * @param bool $newline
     */
    public function write($input, $newline = true)
    {
        echo $input . (($newline) ? "\n" : "");
    }

    /**
     * Writes an empty line
     */
    public function emptyline()
    {
        echo "\n";
    }


}