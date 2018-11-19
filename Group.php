<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 5/12/17
 * Time: 15:42
 */

namespace ItiCps\Support\Code;


/**
 * Class Group
 *
 * @brief It groups a set of nodes without hierarchical dependencies.
 *   It allows the user to access the nodes using place names different from the original ones.
 *   Node hierarchy is not modified, but the original place name of the node is modified.
 *
 * @package ItiCps\Support\Code
 */
class Group
{
    use  PlaceHolderTrait;

    public function link(Node $node, $name) {
        $this->setPlace($node, $name);
    }
}