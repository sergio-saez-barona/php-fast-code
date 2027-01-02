<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Tests\RoundTrip\Models;
use Ssaezba\PhpFastCode\Cdml\CdmlValue;
use Ssaezba\PhpFastCode\Core\Node;
use Ssaezba\PhpFastCode\Facades\CodeFactory;
/**
 * Builds resolution-kinds.cdml: references with a resolution kind. Their classes have to be serializable (the package
 * of all-constructs.cdml is transient, and cdt-datamodel-tool rejects a resolution kind there)
 */
class ResolutionKinds
{
    public static function build(): Node
    {
        $file = CodeFactory::create("file", "resolution-kinds");
        $package = $file->at("package")->addPackage("Probe.Resolution");
        $node = $package->addClass("Node");
        $node->addAttribute("name", "EString");
        $node->addReference("parent", "Node", CdmlValue::optional(), "->")->setResolution("lazy");
        $node->addReference("peers", "Node", CdmlValue::array(), "->")->setResolution("volatile");
        $node->addReference("siblings", "Node", CdmlValue::map("name"), "->")->setResolution("lazy");
        return $file;
    }
}
