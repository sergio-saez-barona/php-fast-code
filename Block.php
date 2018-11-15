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
    public function addContents($block)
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

    public function add($name, ...$arguments)
    {
        // Call to CodeFactory::create()
        $block = self::getFactory()->create($name, $arguments);

        return $this->addContents($block);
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
                return $this->add($name, ...$arguments);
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

    protected function createBlock($name, $arguments)
    {
        $block = null;
        if (count($this->namespaces) == 0) {
            debug_print_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);
            throw new \Exception("Bad block creation initialization sequence. No namespaces provided!");
        }

        foreach ($this->namespaces as $namespace) {
            if (is_array($namespace) && count($namespace) == 2) {
                list($ns, $prefix) = $namespace;
                $classname = $ns . "\\{$prefix}{$name}";
                // cdt_info("Tempative classname: {$classname}");

                if (class_exists($classname, true)) {
                    // cdt_info("  Creating '$classname' ");
                    $block = new $classname(...$arguments);
                    break;
                }

                // Ignores the prefix and tries again
                $namespace = $ns;
            }

            $classname = $namespace . "\\$name";

            if (class_exists($classname, true)) {
                // cdt_info("  Creating '$classname' ");
                $block = new $classname(...$arguments);
                break;
            }
        }

        if (is_null($block)) {
            // Try to find out the child namespace from the first Word
            if (preg_match("/^([A-Z][a-z]*)(.*)/", $name, $match)) {
                foreach ($this->namespaces as $namespace) {
                    if (is_array($namespace) && count($namespace) == 2) {
                        list($ns, $prefix) = $namespace;
                        $classname = $ns . "\\" . $match[1] . "\\{$prefix}" . $match[2];

                        if (class_exists($classname, true)) {
                            // cdt_info("  Creating '$classname' ");
                            $block = new $classname(...$arguments);
                            break;
                        }

                        // Ignores the prefix and tries again
                        $namespace = $ns;
                    }

                    $classname = $namespace . "\\" . $match[1] . "\\" . $match[2];
                    if (class_exists($classname, true)) {
                        // cdt_info("  Creating '$classname' ");
                        $block = new $classname(...$arguments);
                        break;
                    }
                }
            }
        }

        if (is_null($block)) {
            print_r($this->namespaces);
            debug_print_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);
            throw new \Exception("Block '$name' cannot be found!");
        }

        return $block;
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

    public function put($line = "", $newline = true)
    {
        self::$buffer->put($line, $newline);
    }

    public function write($text = "", $newline = true)
    {
        self::$buffer->write($text, $newline);
    }

    public function tab($inc = 1)
    {
        self::$buffer->incColumn($inc);
    }

    public function untab($dec = 1)
    {
        self::$buffer->decColumn($dec);
    }

    public function emptyline()
    {
        $this->put();
    }
}