<?php
/*
 * php-fast-code
 * @file: Test.php
 * @author: ssaez
 */

namespace Ssaezba\PhpFastCode\Test\Support;


abstract class Test implements TestInterface
{
    /** @var string */
    protected $description;

    /**
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }

    /**
     * @param string $description
     */
    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

}