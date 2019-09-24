<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 5/12/17
 * Time: 15:42
 */

namespace ItiCps\Code\Core;

use ItiCps\Code\Contracts\PlaceHolderInterface;

/**
 * Class Group
 *
 * @brief It groups a set of nodes without hierarchical dependencies.
 *   It allows the user to access the nodes using place names different from the original ones.
 *   Node hierarchy and original place names are not modified.
 *
 * @package ItiCps\Code
 */
class Group implements PlaceHolderInterface
{
    use  PlaceHolderTrait;

    /**
     * @param Node $node
     * @param string $name
     * @return Group
     * @throws \Exception
     */
    public function link(Node $node, string $name): Group
    {
        $this->setPlace($node, $name, false);

        return $this;
    }
}