<?php

namespace ItiCps\Code\Plain;

use ItiCps\Code\Node;
use ItiCps\Support\Facades\Log;

class File extends Node
{
    /** @var string */
    private $filename;

    /**
     * File constructor.
     * @param string $filename
     * @param string $extension
     */
    public function __construct(string $filename, string $extension = "")
    {
        parent::__construct();

        if ($extension == "") {
            $this->filename = $filename;
        } else {
            $this->filename = "{$filename}.{$extension}";
        }
    }

    /**
     * @return string
     */
    public function getFilename(): string
    {
        return $this->filename;
    }

    public function dump()
    {
        Log::info("Opening file: '{$this->filename}'");
        Log::incTab();

        ob_start();

        parent::dump();

        file_put_contents($this->filename, ob_get_clean());

        Log::decTab();
        Log::info("Closing file: '{$this->filename}'");
    }

}