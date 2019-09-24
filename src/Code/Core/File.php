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

    /**
     * @param Node $node
     * @return Node
     * @throws \Exception
     */
    protected function appendContents(Node $node): Node
    {
        if (!($node instanceof Text or $node instanceof TextBlock)) {
            throw new \LogicException("You only can add Text or TextBlocks into a File node");
        }

        return parent::appendContents($node);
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