<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 18:48
 */

namespace ItiCps\Code\Php;


trait VisibilityTrait
{
    private string $visibility = "";

    private function checkVisibility(string $visibility): bool
    {
        return in_array($visibility, ["public", "protected", "private", "const"]);
    }

    /**
     * @param string $visibility
     * @return static
     * @throws \Exception
     */
    public function setVisibility(string $visibility): static
    {
        if (!$this->checkVisibility($visibility)) {
            throw new \Exception("Invalid visibility '$visibility' for member '{$this->getName()}'");
        }

        $this->visibility = $visibility;

        return $this;
    }

    /**
     * @return string
     */
    public function getVisibility(): string
    {
        return $this->visibility;
    }

    /**
     * @return void
     * @throws \Exception
     */
    public function guessVisibility(): void
    {
        if ($this->visibility == "" && ($visibility = $this->getPlaceName()) != "" &&
            $this->checkVisibility($visibility)) {
            // Gets the visibility from the place name
            $this->setVisibility($visibility);
        }
    }

    abstract public function getName(): string;
}