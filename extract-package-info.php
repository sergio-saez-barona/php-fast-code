<?php

if (count($argv) < 2) {
    echo "Usage\n\t";
    echo basename($argv[0]) . " composer.json [version]\n";
    exit (1);
}

$fields = [
    "name" => true,
    "version" => true,
    "require" => false,
    "authors" => false,
];

function copy_field(string $filename, array &$target, array $source, string $field, bool $required = true): void
{
    if (isset($source[$field])) {
        $target[$field] = $source[$field];
    } elseif ($required) {
        echo "\n";
        echo "[EE]: Field '$field' is missed in file '$filename'!\n";
        exit (2);
    }
}

array_shift($argv);

$filename = array_shift($argv);
if (!file_exists($filename)) {
    echo "\n";
    echo "[EE]: File '$filename' cannot be opened!\n";
    exit (2);
}

echo "[II]: Processing file '$filename' ... \n";
$input = json_decode(file_get_contents($filename), true);

$data = [];
foreach ($fields as $name => $required) {
    copy_field($filename, $data, $input, $name, $required);
}

// Overriding the version info from CLI
if (count($argv) > 0) {
    echo "[II]: Overwriting version: {$data['version']} -> {$argv[0]}\n";
    $data["version"] = array_shift($argv);
} else {
    echo "[II]: Using current version: {$data['version']}\n";
}

$output = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

$package = explode('/', $data['name'])[1];
$outfile = "{$package}-{$data['version']}.json";

echo "[II]: Writing file '$outfile'... ";
file_put_contents($outfile, $output);
echo "done.\n";


