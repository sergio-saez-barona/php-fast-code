<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 17/11/17
 * Time: 16:58
 */

namespace ItiCps\Code\PlantUML;

use ItiCps\Code\Core\Text;
use ItiCps\Code\Facades\Buffer;

class PlantUMLSentence extends Text
{
    /** @var string $sentence */
    private $sentence;
    
    /**
     * PlantUMLSentence constructor.
     * @param string $sentence
     */
    public function __construct(string $sentence)
    {
        parent::__construct();

        $this->sentence = $sentence;
    }

    /**
     * @param string $sentence
     * @return PlantUMLSentence
     */
    public function setSentence(string $sentence)
    {
        $this->sentence = $sentence;

        return $this;
    }

    public function dump()
    {
        Buffer::put($this->sentence);
    }
}