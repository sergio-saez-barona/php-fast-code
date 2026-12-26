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

namespace Ssaezba\PhpFastCode\Php;


use Ssaezba\AppSupport\Support\Facades\Log;

trait VisibilityTrait
{
    private string $visibility = "";

    private function checkVisibility(string $visibility): bool
    {
        return in_array($visibility, ["public", "protected", "private"]);
    }

    /**
     * @param string $visibility
     * @return static
     */
    public function setVisibility(string $visibility): static
    {
        if (!$this->checkVisibility($visibility)) {
            Log::critical("Invalid visibility '$visibility' for member '{$this->getName()}'");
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