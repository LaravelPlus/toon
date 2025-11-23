<?php

declare(strict_types=1);

use LaravelPlus\Toon\Converters\XmlConverter;

test('converts toon to xml', function () {
    $toon = <<<'TOON'
users[2]{id,name}:
  1,Alice
  2,Bob
TOON;

    $xml = XmlConverter::toXml($toon);
    expect($xml)->toBeString();
    expect($xml)->toContain('<?xml');
    expect($xml)->toContain('users');
});

test('converts xml to toon', function () {
    $xml = <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<root>
    <users>
        <id>1</id>
        <name>Alice</name>
    </users>
    <users>
        <id>2</id>
        <name>Bob</name>
    </users>
</root>
XML;

    $toon = XmlConverter::fromXml($xml);
    expect($toon)->toBeString();
    expect($toon)->toContain('users');
});

test('converts array to xml', function () {
    $data = ['key' => 'value'];
    $xml = XmlConverter::arrayToXml($data);

    expect($xml)->toBeString();
    expect($xml)->toContain('<?xml');
    expect($xml)->toContain('key');
    expect($xml)->toContain('value');
});

test('converts xml to array', function () {
    $xml = <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<root>
    <key>value</key>
</root>
XML;

    $data = XmlConverter::xmlToArray($xml);
    expect($data)->toBeArray();
});

