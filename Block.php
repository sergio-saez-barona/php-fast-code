<?php

namespace ItiCps\Support\Code;


use ItiCps\Support\Str;

class Block
{
    static protected $buffer = null;
    static protected $factory = null;
    private $header = null;
    private $conditionalHeader = false;
    private $footer = null;
    private $conditionalFooter = false;
    private $contents = [];

    private $placeName = "";
    private $parent = null;

    // TRAITS
    use PlaceHolderTrait;

    /**
     * Block constructor.
     * @param null $buffer
     */
    public function __construct($buffer = null)
    {
        if (is_null(self::$buffer)) {
            self::$buffer = new Buffer();
        }

    }

    /**
     * @param Buffer|null $buffer
     */
    public static function setBuffer($buffer)
    {
        self::$buffer = $buffer;
    }

    /**
     * @param null $factory
     */
    public static function setFactory($factory)
    {
        self::$factory = $factory;
    }

    /**
     * @return null
     */
    public static function getFactory(): CodeFactory
    {
        if (is_null(self::$factory)) {
            throw new \Exception("Block cannot find a language factory");
        }

        return self::$factory;
    }

    /**
     * @param mixed $header
     * @param bool $conditional
     * @return Block
     */
    public function setHeader($header, $conditional = false)
    {
        $this->header = $header;
        if ($header instanceof Block) {
            $header->setParent($this);
        }
        $this->conditionalHeader = $conditional;

        return $this;
    }

    /**
     * @param mixed $footer
     * @param bool $conditional
     * @return Block
     */
    public function setFooter($footer, $conditional = false)
    {
        $this->footer = $footer;
        if ($footer instanceof Block) {
            $footer->setParent($this);
        }
        $this->conditionalFooter = $conditional;

        return $this;
    }

    public function hasContents()
    {
        return (count($this->contents) > 0);
    }

    /**
     * @param mixed $block
     * @return Block
     */
    protected function appendContents($block)
    {
        $this->contents[] = $block;
        if ($block instanceof Block) {
            $block->setParent($this);
        }

        return $block;
    }

    /**
     * @return string
     */
    public function getPlaceName()
    {
        return $this->placeName;
    }

    /**
     * @param string $placeName
     */
    public function setPlaceName($placeName)
    {
        $this->placeName = $placeName;
    }

    public function as($name)
    {
        if ($this->parent != null) {
            $this->parent->setPlace($this, $name);
        } else {
            throw new \Exception("Trying to set a new name '$name' to block without parent");
        }

        return $this;
    }

    protected function appendBlock($name, $arguments): Block
    {
        // Call to CodeFactory::create()
        $block = self::getFactory()->create($name, $arguments);

        return $this->appendContents($block);
    }

    public function add($block, ...$arguments): Block
    {
        if (is_string($block)) {
            // $block is the name of the Block
            return $this->appendBlock($block, $arguments);
        } elseif ($block instanceof Block  && count($arguments) == 0) {
            // $block is already a Block, so no arguments are expected
            return $this->appendContents($block);
        } else {
            throw new \LogicException("Invalid invocation to add method");
        }
    }

    public function addString($str)
    {
        $this->appendContents($str);
    }

    /**
     * @param $name
     * @param $arguments
     * @return Block|mixed|null
     *
     * @throws \Exception
     */
    public function __call($name, $arguments)
    {
        preg_match("/^([a-z]*)([A-Z][a-zA-Z]*)/", $name, $match);

        @list(, $method, $first) = $match;
        $name = Str::capsCase2Slug($first);
        switch ($method) {
            case "at":
                return $this->at($name);
                break;
            case "add":
                return $this->appendBlock($name, $arguments);
                break;
            default:
                cdt_fatal_error("Unexpected method '$name' on '" . __CLASS__ . "'");
        }
    }

    public function dump()
    {
        if (!$this->conditionalHeader || $this->hasContents()) {
            $this->dumpBlock($this->header);
        }

        foreach ($this->contents as $item) {
            $this->dumpBlock($item);
        }

        if (!$this->conditionalFooter || $this->hasContents()) {
            $this->dumpBlock($this->footer);
        }
    }

    protected function dumpBlock($block)
    {
        if (is_null($block))
            return;

        if (is_string($block)) {
            $this->put($block);
        } elseif ($block instanceof Block) {
            $block->dump();
        }
    }

    /**
     * @return Block
     */
    public function getParent()
    {
        return $this->parent;
    }

    /**
     * @param Block $parent
     */
    public function setParent(Block $parent)
    {
        $this->parent = $parent;
    }

    protected function put($line = "", $newline = true)
    {
        self::$buffer->put($line, $newline);
    }

    protected function write($text = "", $newline = true)
    {
        self::$buffer->write($text, $newline);
    }

    protected function tab($inc = 1)
    {
        self::$buffer->incColumn($inc);
    }

    protected function untab($dec = 1)
    {
        self::$buffer->decColumn($dec);
    }

    protected function emptyline()
    {
        $this->put();
    }
}