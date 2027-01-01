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
 * Date: 6/10/17
 * Time: 13:39
 */

namespace Ssaezba\PhpFastCode\Typescript;

use Ssaezba\PhpFastCode\Core\TextBlock;
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Facades\CodeFactory;

class TSDataType extends TextBlock
{
    private $constructor;

    /**
     * @param TSMethod $constructor
     */
    public function setConstructor(TSMethod $constructor): void
    {
        $this->constructor = $constructor;
    }

    public function dump(): void
    {
        Buffer::put("export class {$this->getName()} {");

        Buffer::tab();
        parent::dump();
        $this->constructor->dump();
        Buffer::untab();

        Buffer::put("}");
    }

}