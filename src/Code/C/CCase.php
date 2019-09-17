<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 20/10/17
 * Time: 18:19
 */

namespace ItiCps\Support\Code\C;

use ItiCps\Support\Code\Node;

class CCase extends Node
{
    private $labels = [];

    /**
     * CCase constructor.
     * @param $label
     */
    public function __construct($label)
    {
        parent::__construct();

        $this->addLabel($label);
    }

    public function addLabel($label): CCase
    {
        $this->labels[] = $label;

        return $this;
    }

    public function dump()
    {
        $this->untab();
        foreach ($this->labels as $label) {
            $this->put("case {$label}:");
        }
        $this->tab();

        parent::dump();

        $this->put("break;");
    }

}