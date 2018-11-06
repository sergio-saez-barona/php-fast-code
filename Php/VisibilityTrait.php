<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 18:48
 */

namespace ItiCps\Support\Code\Php;


trait VisibilityTrait
{
    private $visibility = "";

    private function checkVisibility($visibility)
    {
        return in_array($visibility, ["public", "protected", "private", "const"]);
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

    public function guessVisibility() {
        if ($this->visibility == "" && ($visibility = $this->getPlaceName()) != "" &&
            $this->checkVisibility($visibility)) {
            // Gets the visibility from the place name
            $this->setVisibility($visibility);
        }
    }

    abstract public function getName();
}