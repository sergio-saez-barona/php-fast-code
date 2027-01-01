<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\PlantUml;

use Ssaezba\PhpFastCode\Core\Node;
use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Facades\CodeFactory;
use Ssaezba\PhpFastCode\C\CParameter;

class PlantUmlClass extends TextBlock
{
    protected $name;
    protected $hasBody = false;

    /**
     * PlantUmlClass constructor.
     * @param $name
     * @param bool $functionDefinition
     */
    public function __construct($name, $functionDefinition = false)
    {
        parent::__construct();

        $this->name = $name;
        $this->hasBody = $functionDefinition;
    }

    public function dump(): void
    {
        Buffer::put("class {$this->name}", !$this->hasBody);
        if ($this->hasBody) {
            Buffer::put(" {");
            Buffer::tab();

            parent::dump();

            Buffer::untab();
            Buffer::put("}");
        }
    }

    /**
     * @param Node $node
     * @return Node
     * @throws \Exception
     */
    public function appendContents(Node $node): Node
    {
        if (!$this->hasBody) {
            throw new \LogicException("Class declarations do not accept any nested element");
        }

        return parent::appendContents($node);
    }

}
