<?php
/**
 * This file is part of ssaezba/php-fast-code.
 *
 * @author Sergio Sáez <ssaezba@upv.edu.es>
 * @copyright 2018-2027 Sergio Sáez
 * @license MIT
 */

namespace Ssaezba\PhpFastCode\Tests\RoundTrip;
use PHPUnit\Framework\Attributes\DataProvider;
use Ssaezba\PhpFastCode\Core\Node;
use Ssaezba\PhpFastCode\Facades\CodeFactory;
use Ssaezba\PhpFastCode\Tests\CdmlTestCase;
use Ssaezba\PhpFastCode\Tests\RoundTrip\Models\AllConstructs;
use Ssaezba\PhpFastCode\Tests\RoundTrip\Models\DatamodelSubset;
use Ssaezba\PhpFastCode\Tests\RoundTrip\Models\ResolutionKinds;
use Ssaezba\PhpFastCode\Tests\RoundTrip\Models\TasksModel;
/**
 * Writes models with the CDML nodes and checks that cdt-datamodel-tool reads the same model as from the original
 * text: the JSON of `check --json --normalize-ids` is equal once the token locations are removed.
 *
 * The tool is taken from the environment variable CDT_DATAMODEL_TOOL. Without it the test is skipped when the
 * default location does not exist.
 */
class RoundTripTest extends CdmlTestCase
{
    private const DEFAULT_TOOL = "/home/ssaez/GIT/GitHub/datamodel-tool/bin/cdt-datamodel-tool";
    private const LOCATION_KEYS = ["tokenFilename", "tokenLine", "tokenColumn"];
    private string $tool;
    private string $work;
    protected function setUp(): void
    {
        parent::setUp();
        $this->tool = getenv("CDT_DATAMODEL_TOOL") ?: self::DEFAULT_TOOL;
        if (!is_file($this->tool)) {
            $this->markTestSkipped("cdt-datamodel-tool not found at {$this->tool} (set CDT_DATAMODEL_TOOL)");
        }
        $this->work = sys_get_temp_dir() . "/cdml-roundtrip-" . uniqid();
        mkdir($this->work);
    }
    protected function tearDown(): void
    {
        if (isset($this->work) && is_dir($this->work)) {
            exec("rm -rf " . escapeshellarg($this->work));
        }
    }
    public static function models(): array
    {
        return [
            "app-template-dsl tasks" => ["tasks-dsl", fn() => TasksModel::build(true)],
            "app-template-model tasks" => ["tasks-model", fn() => TasksModel::build()],
            "all constructs" => ["all-constructs", fn() => AllConstructs::build()],
            "resolution kinds" => ["resolution-kinds", fn() => ResolutionKinds::build()],
            "datamodel subset" => ["datamodel-subset", fn() => DatamodelSubset::build()],
        ];
    }
    #[DataProvider("models")]
    public function testGeneratedModelReadsAsTheOriginal(string $model, callable $builder): void
    {
        $original = $this->prepare("original", __DIR__ . "/models/$model.cdml");
        $this->assertSame(0, $this->check($original)[0], "The original model is not accepted");
        /** @var Node $file */
        $file = $builder();
        $root = CodeFactory::create("directory", "{$this->work}/generated");
        $root->appendContents($file);
        ob_start();
        $root->dump();
        ob_end_clean();
        $generated = "{$this->work}/generated/{$file->getFilename()}";
        $this->assertFileExists($generated);
        $this->copySupportFiles("{$this->work}/generated");
        [$status, $output] = $this->check($generated);
        $this->assertSame(0, $status, "The generated model is not accepted:\n$output\n" . file_get_contents($generated));
        $this->assertEquals($this->json($original), $this->json($generated),
            "Different model for:\n" . file_get_contents($generated));
    }
    private function prepare(string $dir, string $source): string
    {
        mkdir("{$this->work}/$dir");
        $path = "{$this->work}/$dir/" . basename($source);
        copy($source, $path);
        $this->copySupportFiles("{$this->work}/$dir");
        return $path;
    }
    /**
     * The models import parser-support.cdml, which the tool installs next to its own vendor directory
     */
    private function copySupportFiles(string $dir): void
    {
        $support = dirname($this->tool, 2) . "/vendor/ssaezba/parser-support/cdml/parser-support.cdml";
        if (!is_file($support)) {
            $this->markTestSkipped("parser-support.cdml not found at $support");
        }
        copy($support, "$dir/parser-support.cdml");
    }
    /**
     * @return array{int, string} exit status and output
     */
    private function check(string $path): array
    {
        $command = escapeshellarg(PHP_BINARY) . " " . escapeshellarg($this->tool)
            . " check --json --normalize-ids " . escapeshellarg($path) . " 2>&1";
        exec($command, $lines, $status);
        return [$status, implode("\n", $lines)];
    }
    private function json(string $path): array
    {
        $this->assertFileExists("$path.json");
        return $this->withoutLocations(json_decode(file_get_contents("$path.json"), true, 512, JSON_THROW_ON_ERROR));
    }
    private function withoutLocations(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }
        $result = [];
        foreach ($value as $key => $item) {
            if (!in_array($key, self::LOCATION_KEYS, true)) {
                $result[$key] = $this->withoutLocations($item);
            }
        }
        return $result;
    }
}
