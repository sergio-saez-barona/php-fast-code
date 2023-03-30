<?php

$program = basename($argv[0]);
if (count($argv) < 3) {
    echo "Usage\n\t";
    echo "{$program} URL <package.json>+\n";
    exit (1);
}

function copy_field(string $filename, array &$target, array $source, string $field, bool $required = true): void
{
    if (isset($source[$field])) {
        $target[$field] = $source[$field];
    } elseif ($required) {
        echo "\n";
        die("[EE]: Field '$field' is missed in file '$filename'!\n");
    }
}

// Removing filename
array_shift($argv);

// Getting the URL
$url = rtrim(array_shift($argv), "/");
if (!str_starts_with($url, "http")) {
    echo "\n";
    echo "[WW]: Maybe URL is missed!\n";
    echo "\n      Usage: {$program} URL <package.json>+\n\n";
    die("[EE]: URL is expected to start with 'http'!\n");
}

$data["packages"] = [];
$package = "";
while ($filename = array_shift($argv)) {
    if (!file_exists($filename)) {
        echo "\n";
        die("[EE]: File '$filename' cannot be opened!\n");
    }

    echo "[II]: Processing file '$filename' ... \n";
    $input = json_decode(file_get_contents($filename), true);

    if (!$package) {
        $package = explode('/', $input['name'])[1];
    } elseif ($package != explode('/', $input['name'])[1]) {
        die("[EE]: Inconsistent package name in input file '$filename'. '$package' is expected!\n");
    }

    $input["dist"] = [
        "url" => "{$url}/{$package}-{$input['version']}.zip",
        "type" => "zip"
    ];

    $data["packages"][$input["name"]][] = $input;
}

$outfile = "{$package}.json";
$output = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

echo "[II]: Writing file '$outfile'... ";
file_put_contents($outfile, $output);
echo "done.\n";


