<?php
/**
 * Created by PhpStorm.
 * User: ssaez
 * Date: 14/11/18
 * Time: 12:41
 */

namespace ItiCps\Code;

use ItiCps\Code\Contracts\BufferInterface;
use ItiCps\Code\Contracts\CodeInterface;
use ItiCps\Code\Contracts\CodeFactoryInterface;
use ItiCps\Code\Facades\CodeFactory;

class CodeManager implements CodeInterface
{
    private array $factories = [];
    private string $currentLanguage = "";

    private array $languages = [
        "core" => [
            "file" => \ItiCps\Code\Core\File::class,
            "directory" => \ItiCps\Code\Core\Directory::class,

            "new-line" => \ItiCps\Code\Core\NewLine::class,
            "empty-line" => \ItiCps\Code\Core\NewLine::class,
            "tab" => \ItiCps\Code\Core\Tab::class,
            "untab" => \ItiCps\Code\Core\Untab::class,

            "block" => \ItiCps\Code\Core\Block::class,
            "text-block" => \ItiCps\Code\Core\TextBlock::class,
            "string" => \ItiCps\Code\Core\TextString::class,
            "text" => \ItiCps\Code\Core\TextString::class,
        ]
    ];

    /**
     * CodeManager constructor.
     */
    public function __construct()
    {
        // Facades registration
        app()->singleton(BufferInterface::class, Buffer::class);
    }

    /**
     * @return string
     */
    public function getCurrentLanguage(): string
    {
        return $this->currentLanguage;
    }

    /**
     * @param string $lang
     * @return string
     */
    public function setCurrentLanguage(string $lang): string
    {
        $prevLang = $this->currentLanguage;

        if ($lang != $this->currentLanguage) {
            // Sets the default factory in the app container
            $factory = $this->findFactory($lang);
            app()->instance(CodeFactoryInterface::class, $factory);
            CodeFactory::swap($factory);

            $this->currentLanguage = $lang;
        }

        return $prevLang;
    }

    /**
     * @param string $lang
     * @return NodeFactory
     */
    private function findFactory(string $lang): NodeFactory
    {
        if (!array_key_exists($lang, $this->factories)) {
            // CodeFactory has to be created
            $repository = $this->getLanguageConstructs($lang);

            $this->factories[$lang] = new NodeFactory($lang, $repository);
        }

        return $this->factories[$lang];
    }

    /**
     * @param string $lang
     * @return mixed
     */
    private function getLanguageConstructs(string $lang): array
    {
        if (!array_key_exists($lang, $this->languages)) {
            throw new \LogicException("Support for language '$lang' does not exist!");
        }

        return $this->languages[$lang];
    }

    /**
     * Provides information about the registered languages
     * @return array
     */
    public function getLanguages(): array
    {
        return $this->languages;
    }

    /**
     * @param string $lang
     * @param array $constructs
     * @param string $extends
     */
    public function addLanguage(string $lang, array $constructs, string $extends = "core"): void
    {
        if (array_key_exists($lang, $this->languages)) {
            throw new \LogicException("Support for language '$lang' already registered!");
        }

        $constructs += $this->getLanguageConstructs($extends);

        foreach($constructs as $label => $className) {
            if (!$className) {
                unset($constructs[$label]);
            }
        }

        $this->languages[$lang] = $constructs;
    }

}