<?php

$url = 'https://raw.githubusercontent.com/dr5hn/countries-states-cities-database/master/json/countries.json';
$raw = @file_get_contents($url);
if ($raw === false) {
    fwrite(STDERR, "Failed to fetch countries.json\n");
    exit(1);
}

$rows = json_decode($raw, true);
if (! is_array($rows)) {
    fwrite(STDERR, "Invalid JSON\n");
    exit(1);
}

$out = [
    'schema_version' => '1.0.0',
    'default' => 'KE',
    'countries' => [],
];

foreach ($rows as $row) {
    $dial = trim((string) ($row['phonecode'] ?? ''));
    if ($dial === '' || $dial === '0') {
        continue;
    }
    if ($dial[0] !== '+') {
        $dial = '+'.$dial;
    }

    $out['countries'][] = [
        'code' => (string) ($row['iso2'] ?? ''),
        'name' => (string) ($row['name'] ?? ''),
        'dial' => $dial,
        'flag' => (string) ($row['emoji'] ?? ''),
    ];
}

usort($out['countries'], fn (array $a, array $b) => strcasecmp($a['name'], $b['name']));

$path = dirname(__DIR__).'/resources/data/phone-country-codes.json';
file_put_contents($path, json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)."\n");

echo count($out['countries'])." countries written to {$path}\n";