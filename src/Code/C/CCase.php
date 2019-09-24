<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 20/10/17
 * Time: 18:19
 */

namespace ItiCps\Code\C;

use ItiCps\Code\Core\TextBlock;
use ItiCps\Code\Facades\Buffer;

class CCase extends TextBlock
{
    private $labels = [];

    /**
     * CCase constructor.
     * @param $label
     */
    public function __construct($label)
    {
        $this->addLabel($label);
    }

    public function addLabel(string $label): CCase
    {
        $this->labels[] = $label;

        return $this;
    }

    public function dump()
    {
        Buffer::untab();
        foreach ($this->labels as $label) {
            Buffer::put("case {$label}:");
        }
        Buffer::tab();

        parent::dump();

        Buffer::put("break;");
    }

}