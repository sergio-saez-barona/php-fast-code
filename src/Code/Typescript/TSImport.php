<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 25/05/18
 * Time: 10:29
 */

namespace ItiCps\Code\Typescript;

use ItiCps\Code\Core\Text;
use ItiCps\Code\Facades\Buffer;
use AppSupport\Utilities\Str;

class TSImport extends Text
{
    private string $name;
    private string $path;

    /**
     * TSImport constructor.
     * @param string $name
     * @param string $path
     */
    public function __construct(string $name, string $path)
    {
        $this->name = $name;
        $this->path = $path;
    }

    public function dump(): void
    {
        Buffer::put("import { {$this->name} } from '{$this->path}';");
    }


}