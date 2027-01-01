<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Core;

use Ssaezba\AppSupport\Support\Facades\Log;

class File extends Block
{
    use HeaderFooterTrait;

    private string $filename;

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

    protected function preDump(): void
    {
        Log::info("Creating file: '{$this->filename}'");
        Log::incTab();

        ob_start();

        $this->dumpNode($this->header);
    }

    protected function postDump(): void
    {
        $this->dumpNode($this->footer);

        file_put_contents($this->filename, ob_get_clean());

        Log::decTab();
    }

}