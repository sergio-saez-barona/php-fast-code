<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 5/12/17
 * Time: 15:19
 */

namespace ItiCps\Support\Code;

trait PlaceHolderTrait
{
    private $places = [];

    public function at($name)
    {
        return $this->getPlace($name);
    }

    public function getPlace($name)
    {
        if (isset($this->places[$name])) {
            return $this->places[$name];
        } elseif (strpos($name, ".") !== false) {
            $path = explode(".", $name, 2);

            // Hierarchical place name
            return $this->getPlace($path[0])->getPlace($path[1]);
        }

        throw new \Exception("Invalid node with name '$name'");
    }

    public function setPlace(Node $node, $name, $modifyPlaceName = true)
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

}