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
 * Date: 5/12/17
 * Time: 15:19
 */

namespace Ssaezba\PhpFastCode\Core;

use Ssaezba\PhpFastCode\Contracts\PlaceHolderInterface;
use Ssaezba\AppSupport\Support\Facades\Log;

trait PlaceHolderTrait
{
    private array $places = [];
    private array $placesDoc = [];

    /**
     * @param string $name
     * @return mixed
     */
    public function at(string $name): Block
    {
        return $this->getPlace($name);
    }

    /**
     * @param string $name
     * @param bool $ignoreError
     * @return Block|null
     */
    public function getPlace(string $name, bool $ignoreError = false): ?Block
    {
        if (isset($this->places[$name])) {
            return $this->places[$name];
        } elseif (str_contains($name, ".")) {
            $path = explode(".", $name, 2);

            // Hierarchical place name
            return $this->getPlace($path[0], $ignoreError)?->getPlace($path[1], $ignoreError);
        } elseif ($ignoreError) {
            return null;
        } else {
            Log::critical("Invalid node with name '$name'");
        }

        return null;
    }

    /**
     * @param Node $node
     * @param string $name
     * @param bool $modifyPlaceName
     */
    public function setPlace(Node $node, string $name, bool $modifyPlaceName = true): void
    {
        if (!isset($this->places[$name])) {
            $this->places[$name] = $node;
            if ($modifyPlaceName) {
                $node->setPlaceName($name);
            }
        } else {
            Log::critical("Trying to use an invalid name or the name '$name' is already in use");
        }
    }

    public function unsetPlace(string $name): void
    {
        unset($this->places[$name]);
    }

    /**
     * @param string $name
     * @return string
     */
    public function getPlaceDoc(string $name): string
    {
        if (isset($this->placesDoc[$name])) {
            return $this->placesDoc[$name];
        } else {
            return "";
        }
    }

    /**
     * @param string $name
     * @param string $text
     */
    public function setPlaceDoc(string $name, string $text): void
    {
        $this->placesDoc[$name] = $text;
    }

}