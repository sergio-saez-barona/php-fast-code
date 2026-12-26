<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2026 Sergio Sáez
 * @license MIT
 */

/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 16:58
 */

namespace Ssaezba\PhpFastCode\PlantUml;

use Ssaezba\PhpFastCode\Core\Text;
use Ssaezba\PhpFastCode\Facades\Buffer;

class PlantUmlSentence extends Text
{
    /** @var string $sentence */
    private $sentence;
    
    /**
     * PlantUmlSentence constructor.
     * @param string $sentence
     */
    public function __construct(string $sentence)
    {
        parent::__construct();

        $this->sentence = $sentence;
    }

    /**
     * @param string $sentence
     * @return PlantUmlSentence
     */
    public function setSentence(string $sentence)
    {
        $this->sentence = $sentence;

        return $this;
    }

    public function dump(): void
    {
        Buffer::put($this->sentence);
    }
}