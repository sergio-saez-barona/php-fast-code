<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 5/12/17
 * Time: 15:19
 */

namespace ItiCps\Code\Core;

use ItiCps\Code\Contracts\PlaceHolderInterface;

trait PlaceHolderTrait
{
    private array $places = [];
    private array $placesDoc = [];

    /**
     * @param string $name
     * @return mixed
     * @throws \Exception
     */
    public function at(string $name): Node
    {
        return $this->getPlace($name);
    }

    /**
     * @param string $name
     * @return mixed
     * @throws \Exception
     */
    public function getPlace(string $name)
    {
        if (isset($this->places[$name])) {
            return $this->places[$name];
        } elseif (strpos($name, ".") !== false) {
            $path = explode(".", $name, 2);

            // Hierarchical place name
            return $this->getPlace($path[0])->getPlace($path[1]);
        } else {
            throw new \Exception("Invalid node with name '$name'");
        }
    }

    /**
     * @param Node $node
     * @param string $name
     * @param bool $modifyPlaceName
     * @throws \Exception
     */
    public function setPlace(Node $node, string $name, bool $modifyPlaceName = true)
    {
        if ($node instanceof Node) {
            if (!is_null($name) && !isset($this->places[$name])) {
                $this->places[$name] = $node;
                if ($modifyPlaceName) {
                    $node->setPlaceName($name);
                }
            } else {
                throw new \Exception("Trying to use an invalid name or the name '$name' is already in use");
            }
        } else {
            throw new \Exception("Invalid node with name '$name'");
        }
    }

    /**
     * @param string $name
     * @return string
     */
    public function getPlaceDoc(string $name) : string
    {
        if (isset($this->placesDoc[$name])) {
            return $this->placesDoc[$name];
        } else {
            return "";
        }
    }

    /**
     * @param string $name
     */
    public function setPlaceDoc(string $name, string $text)
    {
        $this->placesDoc[$name] = $text;
    }

}