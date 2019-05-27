<?php

namespace ItiCps\Support\Code;


use ItiCps\Support\Str;

class Node
{
    static protected $buffer = null;
    static protected $factory = null;

    protected $nodeName = "";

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
     * Node constructor.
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
     * @param CodeFactory $factory
     */
    public static function setFactory(CodeFactory $factory)
    {
        self::$factory = $factory;
    }

    /**
     * @return CodeFactory
     * @throws \Exception
     */
    public static function getFactory(): CodeFactory
    {
        if (is_null(self::$factory)) {
            throw new \Exception("Node cannot find a language factory");
        }

        return self::$factory;
    }

    public static function create($nodeName, ...$arguments): Node
    {
        return self::getFactory()->create($nodeName, $arguments);
    }

    /**
     * @return string
     */
    public function getNodeName(): string
    {
        return $this->nodeName;
    }

    /**
     * @param string $nodeName
     */
    public function setNodeName(string $nodeName)
    {
        $this->nodeName = $nodeName;
    }

    /**
     * @param mixed $header
     * @param bool $conditional
     * @return Node
     */
    public function setHeader($header, $conditional = false): Node
    {
        $this->header = $header;
        if ($header instanceof Node) {
            $header->setParent($this);
        }
        $this->conditionalHeader = $conditional;

        return $this;
    }

    /**
     * @param mixed $footer
     * @param bool $conditional
     * @return Node
     */
    public function setFooter($footer, $conditional = false): Node
    {
        $this->footer = $footer;
        if ($footer instanceof Node) {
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
     * @param Node $node
     * @return Node
     */
    protected function appendContents(Node $node): Node
    {
        $this->contents[] = $node;
        $node->setParent($this);

        return $node;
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

    /**
     * @param string $name
     * @return $this
     * @throws \Exception
     */
    public function as(string $name)
    {
        if (!is_null($this->parent)) {
            $this->parent->setPlace($this, $name);
        } else {
            throw new \Exception("Trying to set a new name '$name' to node without parent");
        }

        return $this;
    }

    protected function appendNode($name, $arguments): Node
    {
        // Call to CodeFactory::create()
        $node = self::getFactory()->create($name, $arguments);

        return $this->appendContents($node);
    }

    public function add($node, ...$arguments): Node
    {
        if (is_string($node)) {
            // $node is the name of the Node
            return $this->appendNode($node, $arguments);
        } elseif ($node instanceof Node && count($arguments) == 0) {
            // $node is already a Node, so no arguments are expected
            return $this->appendContents($node);
        } else {
            throw new \LogicException("Invalid invocation to add method");
        }
    }

    public function addString(string $str): Node
    {
        return $this->appendContents(new StringNode($str));
    }

    /**
     * @param $methodName
     * @param $arguments
     * @return Node|mixed|null
     *
     * @throws \Exception
     */
    public function __call($methodName, $arguments)
    {
        preg_match("/^([a-z]*)([A-Z][a-zA-Z]*)/", $methodName, $match);

        @list(, $method, $first) = $match;
        $name = Str::capsCase2Slug($first);
        switch ($method) {
            case "at":
                return $this->at($name);
                break;
            case "add":
                return $this->appendNode($name, $arguments);
                break;
            default:
                cdt_fatal_error("Unexpected method '$name' on '" . __CLASS__ . "'");
        }
    }

    public function dump()
    {
        if (!$this->conditionalHeader || $this->hasContents()) {
            $this->dumpNode($this->header);
        }

        foreach ($this->contents as $item) {
            $this->dumpNode($item);
        }

        if (!$this->conditionalFooter || $this->hasContents()) {
            $this->dumpNode($this->footer);
        }
    }

    protected function dumpNode($node)
    {
        if (is_null($node))
            return;

        $node->dump();
    }

    /**
     * @return Node
     */
    public function getParent()
    {
        return $this->parent;
    }

    /**
     * @param Node $parent
     */
    public function setParent(Node $parent)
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