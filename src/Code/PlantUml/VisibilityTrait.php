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
 * Time: 18:48
 */

namespace Ssaezba\PhpFastCode\PlantUml;

trait VisibilityTrait
{
    private $visibility = "";
    private $visibilitySymbols = [
        "public" => "+",
        "protected" => "#",
        "private" => "-",
    ];

    private function checkVisibility($visibility)
    {
        return in_array($visibility, ["public", "protected", "private"]);
    }

    public function setVisibility($visibility)
    {
        if (!$this->checkVisibility($visibility)) {
            throw new \Exception("Invalid visibility '$visibility' for member '{$this->getName()}'");
        }

        $this->visibility = $visibility;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getVisibility()
    {
        return $this->visibility;
    }

    /**
     * @return mixed
     */
    public function getVisibilitySymbol()
    {
        return $this->visibilitySymbols[$this->visibility];
    }

    public function guessVisibility() {
        if ($this->visibility == "" && ($visibility = $this->getPlaceName()) != "" &&
            $this->checkVisibility($visibility)) {
            // Gets the visibility from the place name
            $this->setVisibility($visibility);
        }
    }

    abstract public function getName();
}