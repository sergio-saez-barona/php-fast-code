<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Typescript;

use Ssaezba\PhpFastCode\Facades\Buffer;

trait ParametersTrait
{
    protected array $parameters = [];

    /**
     * @param string $name
     * @param string $type
     * @return TSParameter
     */
    public function addParameter(string $name, string $type): TSParameter
    {
        $parameter = new TSParameter($name, $type);
        $this->parameters[] = $parameter;

        return $parameter;
    }

    /**
     * @param bool $multiline
     */
    protected function putParameters(bool $multiline = true): void
    {
        if (empty($this->parameters)) {
            return;
        }

        if ($multiline) {
            Buffer::tab();
        }

        $list = [];
        foreach ($this->parameters as $parameter) {
            $list[] = $parameter->toString();
        }
        Buffer::put(implode(($multiline) ? ",\n" : ", ", $list), $multiline);

        if ($multiline) {
            Buffer::untab();
        }
    }

}