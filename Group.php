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
 * @brief It groups a set of blocks without hierarchical dependencies.
 *   It allows the user to access the blocks using place names different from the original ones.
 *   Block hierarchy is not modified.
 *
 * @package ItiCps\Support\Code
 */
class Group
{
    use  PlaceHolderTrait;

    public function link(Block $block, $name) {
        $this->setPlace($block, $name);
    }
}