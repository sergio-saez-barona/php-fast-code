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
use ItiCps\Utilities\Str;

class TSImport extends Text
{
    private $name;
    private $path;

    /**
     * TSImport constructor.
     * @param $name
     * @param $path
     */
    public function __construct(string $name, string $path)
    {
        parent::__construct();

        $this->name = $name;
        $this->path = $path;
    }

    public function dump()
    {
        Buffer::put("import {{$this->name}} from '{$this->path}';");
    }


}