<?php


namespace Ssaezba\PhpFastCode\Cdml\Traits;

trait CdmlNamedTrait
{
    /** @var string $name */
    protected $name;

    /**
     * CdmlNamedTrait constructor.
     * @param string $name
     */
    public function __construct(string $name)
    {
        $this->name = $name;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $name
     */
    public function setName(string $name)
    {
        $this->name = $name;
    }

}