<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 5/12/17
 * Time: 15:42
 */

namespace Ssaezba\PhpFastCode\Core;

use Ssaezba\PhpFastCode\Contracts\PlaceHolderInterface;

/**
 * Class View
 *
 * @brief It groups a set of nodes without hierarchical dependencies.
 *   It allows the user to access the nodes using place names different from the original ones.
 *   Node hierarchy and original place names are not modified.
 *
 * @package Ssaezba\PhpFastCode
 */
class View implements PlaceHolderInterface
{
    use  PlaceHolderTrait;

    /**
     * @param Node $node
     * @param string $name
     * @param bool $overwrite
     * @return View
     */
    public function link(Node $node, string $name, bool $overwrite = true): View
    {
        if ($overwrite) {
            $this->unsetPlace($name);
        }

        $this->setPlace($node, $name, false);

        return $this;
    }

    /**
     * @param string $name
     * @return $this
     */
    public function unlink(string $name): View
    {
        $this->unsetPlace($name);

        return $this;
    }
}