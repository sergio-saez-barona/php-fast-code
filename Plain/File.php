<?php

namespace ItiCps\Support\Code\Plain;

use ItiCps\Support\Code\Block;

class File extends Block
{
    private $filename;

    /**
     * File constructor.
     * @param $filename
     */
    public function __construct($filename)
    {
        parent::__construct();

        $this->filename = $filename;
    }

    /**
     * @return string
     */
    public function getFilename()
    {
        return $this->filename;
    }

    public function dump()
    {
        cdt_info("Opening file: '{$this->filename}'");
        cdt_tab_inc();

        ob_start();

        parent::dump();

        file_put_contents($this->filename, ob_get_clean());

        cdt_tab_dec();
        cdt_info("Closing file: '{$this->filename}'");
    }

}