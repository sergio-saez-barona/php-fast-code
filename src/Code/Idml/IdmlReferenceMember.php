<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Idml;

use ErrorException;use Ssaezba\PhpFastCode\Facades\Buffer;use Ssaezba\PhpFastCode\Idml\Traits\IdmlFlagsTrait;use Ssaezba\AppSupport\Support\Facades\Log;

class IdmlReferenceMember extends IdmlModelItem
{
    use IdmlFlagsTrait;

    private string $alias = "";
    private bool $containment = false;
    private bool $owner = false;
    private string $target = "";
    private string $opposite = "";
    private ?IdmlCardinality $cardinality = null;
    private bool $map = false;
    private string $referencedBy = "";
    private string $indexedBy = "";

    public function __construct(string $name, string $target)
    {
        parent::__construct($name);

        $this->target = $target;
        $this->cardinality = new IdmlCardinality();
    }

    /**
     * @param bool $containment
     * @return IdmlReferenceMember
     */
    public function setContainment(bool $containment): static
    {
        if ($this->owner && $containment) {
            Log::critical("Reference cannot be of type containment and owner");
        }
        $this->containment = $containment;

        return $this;
    }

    /**
     * @param bool $owner
     * @return IdmlReferenceMember
     */
    public function setOwner(bool $owner): static
    {
        if ($this->containment && $owner) {
            Log::critical("Reference cannot be of type containment and owner");
        }
        $this->owner = $owner;

        return $this;
    }

    /**
     * @param string $target
     * @param string $opposite
     * @return IdmlReferenceMember
     */
    public function setTarget(string $target, string $opposite = ""): static
    {
        $this->target = $target;
        $this->opposite = $opposite;

        return $this;
    }

    /**
     * @param int $cardinality
     * @return IdmlReferenceMember
     */
    public function setCardinality(int $cardinality): static
    {
        $this->cardinality = new IdmlCardinality($cardinality);

        return $this;
    }

    /**
     * @param string $alias
     * @throws ErrorException
     */
    public function setAlias(string $alias): static
    {
        if ($this->map && $alias) {
            throw new ErrorException("Reference cannot be of type map and alias");
        }
        $this->alias = $alias;

        return $this;
    }

    /**
     * @param bool $map
     * @return IdmlReferenceMember
     */
    public function setMap(bool $map): static
    {
        if ($this->alias && $map) {
            Log::critical("Reference cannot be of type map and alias");
        }
        $this->map = $map;

        return $this;
    }

    /**
     * @param string $referencedBy
     * @return IdmlReferenceMember
     */
    public function setReferencedBy(string $referencedBy): static
    {
        if ($this->alias) {
            Log::critical("Reference cannot be of type map and alias");
        }
        $this->map = true;
        $this->referencedBy = $referencedBy;

        return $this;
    }

    /**
     * @param string $indexedBy
     * @return IdmlReferenceMember
     */
    public function setIndexedBy(string $indexedBy): static
    {
        if ($this->alias) {
            Log::critical("Reference cannot be of type map and alias");
        }
        $this->map = true;
        $this->indexedBy = $indexedBy;

        return $this;
    }

    public function dump(): void
    {
        $relation = $this->getRelation();
        $target = $this->getTarget();
        $cardinality = $this->cardinality->getValue();
        if ($cardinality) {
            $cardinality = " {$cardinality}";
        }

        Buffer::put("{$this->name} {$relation} {$target}{$cardinality}", false);
        if ($this->map) {
            $this->addToFlags("map");
        }
        $this->dumpFlags(false);

        if ($this->alias) {
            Buffer::put(" alias {$this->alias}", false);
        }
        if ($this->referencedBy) {
            Buffer::put(" referencedBy {$this->referencedBy}", false);
        }
        if ($this->indexedBy) {
            Buffer::put(" indexedBy {$this->indexedBy}", false);
        }
        Buffer::emptyline();

        $this->dumpExtensions();
    }

    private function getRelation(): string
    {
        if ($this->containment) {
            return "=>";
        } elseif ($this->owner) {
            return "->>";
        } else {
            return "->";
        }
    }

    private function getTarget() : string
    {
        return ($this->opposite) ? "{$this->opposite} : {$this->target}" : $this->target ;
    }
}