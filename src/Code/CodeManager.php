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
 * Date: 14/11/18
 * Time: 12:41
 */

namespace Ssaezba\PhpFastCode;

use Ssaezba\PhpFastCode\Contracts\BufferInterface;
use Ssaezba\PhpFastCode\Contracts\CodeInterface;
use Ssaezba\PhpFastCode\Contracts\CodeFactoryInterface;
use Ssaezba\PhpFastCode\Facades\CodeFactory;

class CodeManager implements CodeInterface
{
    private array $factories = [];
    private string $currentLanguage = "";

    private array $languages = [
        "core" => [
            "file" => \Ssaezba\PhpFastCode\Core\File::class,
            "directory" => \Ssaezba\PhpFastCode\Core\Directory::class,

            "new-line" => \Ssaezba\PhpFastCode\Core\NewLine::class,
            "empty-line" => \Ssaezba\PhpFastCode\Core\NewLine::class,
            "tab" => \Ssaezba\PhpFastCode\Core\Tab::class,
            "untab" => \Ssaezba\PhpFastCode\Core\Untab::class,

            "block" => \Ssaezba\PhpFastCode\Core\Block::class,
            "text-block" => \Ssaezba\PhpFastCode\Core\TextBlock::class,
            "string" => \Ssaezba\PhpFastCode\Core\TextString::class,
            "text" => \Ssaezba\PhpFastCode\Core\TextString::class,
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