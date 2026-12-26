<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 17:57
 */

namespace Ssaezba\PhpFastCode\PlantUml;

use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

class PlantUmlField extends Text
{
    use VisibilityTrait;

    private $name = "";
    private $type = "";
    private $prefix = "";

     /**
     * PlantUmlField constructor.
     * @param string $name
     */
    public function __construct($name, $type)
    {
        parent::__construct("");

        $this->name = $name;
        $this->type = $type;
    }

    public function getName()
    {
        return $this->name;
    }

    /**
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @param string $type
     * @return PlantUmlField
     */
    public function setType(string $type)
    {
        $this->type = $type;

        return $this;
    }


       /**
     * @return string
     */
    public function getPrefix(): string
    {
        return $this->prefix;
    }

     /**
     * @param string $prefix
     * @return PlantUmlField
     */
    public function setPrefix(string $prefix): PlantUmlField
    {
        $this->prefix = $prefix;

        return $this;
    }

    public function dump(): void
    {
        $this->guessVisibility(); // Guess visibility if not set

        if ($this->getVisibility() != "") {
            Buffer::put("{$this->getVisibilitySymbol()} ", false);
        }

        if ($this->prefix != "") {
            Buffer::put("{$this->prefix} ", false);
        }

        Buffer::put("{$this->name}: {$this->type}");
    }
}