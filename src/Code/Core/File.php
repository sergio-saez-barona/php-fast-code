<?php

namespace ItiCps\Code\Core;

use ItiCps\Support\Facades\Log;

class File extends Block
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
        $this->allow(TextBlock::class, Text::class);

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

    protected function dumpPrefix()
    {
        Log::info("Opening file: '{$this->filename}'");
        Log::incTab();

        ob_start();
    }

    protected function dumpSuffix()
    {
        file_put_contents($this->filename, ob_get_clean());

        Log::decTab();
        Log::info("Closing file: '{$this->filename}'");
    }

}