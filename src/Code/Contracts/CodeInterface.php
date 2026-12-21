<?php

namespace Ssaezba\PhpFastCode\Contracts;

interface CodeInterface
{
    /**
     * @param string $lang
     */
    public function setCurrentLanguage(string $lang): string;

    /**
     * @return string
     */
    public function getCurrentLanguage(): string;
}