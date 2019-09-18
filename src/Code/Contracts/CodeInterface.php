<?php

namespace ItiCps\Code\Contracts;

interface CodeInterface
{
    /**
     * @param string $lang
     */
    public function setCurrentLanguage(string $lang);

    /**
     * @return string
     */
    public function getCurrentLanguage(): string;
}