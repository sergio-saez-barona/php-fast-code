<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Idml;

use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Idml\Traits\IdmlNamedTrait;

abstract class IdmlNamedItem extends Text
{
    use IdmlNamedTrait;
}