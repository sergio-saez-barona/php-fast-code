<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 14/11/18
 * Time: 12:41
 */

namespace ItiCps\Support\Code;

class CodeManager
{
    private $configFile = "config.php";
    private $languages = [];
    private $factories = [];
    private $currentLanguage = "";

    /**
     * CodeManager constructor.
     */
    public function __construct()
    {
        foreach (require($this->configFile) as $lang => $langConfig) {
            $config = require($langConfig);
            $info = [];
            if (array_key_exists("extends", $config)) {
                $info["extends"] = $config["extends"];
            }
            if (!array_key_exists("factory", $config)) {
                throw new \LogicException("Invalid language '$lang' configuration. A factory description is required");
            }

            $info["factory"] = $config["factory"];

            $this->setLanguageInfo($lang, $info);
        }

    }

    /**
     * @param string $lang
     */
    public function setCurrentLanguage(string $lang)
    {
        if ($lang === $this->currentLanguage)
            return;

        // Sets the default factory in the root Node
        $factory = $this->getFactory($lang);
        Node::setFactory($factory);

        $this->currentLanguage = $lang;
    }

    /**
     * @return string
     */
    public function getCurrentLanguage(): string
    {
        return $this->currentLanguage;
    }

    /**
     * @param $lang
     * @return CodeFactory
     */
    private function getFactory($lang): CodeFactory
    {
        if (!array_key_exists($lang, $this->factories)) {
            // CodeFactory has to be created
            $repository = $this->getLanguageRepository($lang);

            $this->factories[$lang] = new CodeFactory($lang, $repository);
        }

        return $this->factories[$lang];
    }

    /**
     * @param string $lang
     * @return mixed
     */
    private function getLanguageInfo(string $lang)
    {
        if (!array_key_exists($lang, $this->languages)) {
            throw new \LogicException("Support for language '$lang' does not exist!");
        }

        return $this->languages[$lang];
    }

    /**
     * @param string $lang
     * @param array $info
     */
    private function setLanguageInfo(string $lang, array $info)
    {
        if (array_key_exists($lang, $this->languages)) {
            throw new \LogicException("Support for language '$lang' already registered!");
        }

        $this->languages[$lang] = $info;
    }

    /**
     * @param $lang
     * @param array $used
     * @return mixed
     */
    private function getLanguageRepository($lang, $used = [])
    {
        $config = $this->getLanguageInfo($lang);

        if (isset($used[$lang]) and $used[$lang]) {
            throw new \LogicException("Invalid language '$lang' configuration. Recursive extension!");
        }

        $repository = $config["factory"];
        $used[$lang] = true;
        if (array_key_exists("extends", $config)) {
            $repository += $this->getLanguageRepository($config["extends"], $used);
        }

        return $repository;
    }

}