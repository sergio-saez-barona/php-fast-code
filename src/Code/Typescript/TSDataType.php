<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 6/10/17
 * Time: 13:39
 */

namespace ItiCps\Code\Typescript;

use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;
use ItiCps\Code\Facades\CodeFactory;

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