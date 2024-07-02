<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 16:58
 */

namespace ItiCps\Code\PlantUml;

use ItiCps\Code\Core\Text;
use ItiCps\Code\Facades\Buffer;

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