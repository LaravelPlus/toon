<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use LaravelPlus\Toon\ToonHelper;
use LaravelPlus\Toon\ToonManager;
use LaravelPlus\Toon\Tests\Models\User;

beforeEach(function () {
    Schema::create('users', function ($table) {
        $table->id();
        $table->string('name');
        $table->string('email');
        $table->timestamps();
    });
    
    Schema::create('posts', function ($table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('title');
        $table->text('content');
        $table->timestamps();
    });
});

test('encodes data with fluent interface', function () {
    $manager = new ToonManager();
    $helper = new ToonHelper($manager, ['key' => 'value']);

    $toon = $helper->encode();

    expect($toon)->toBeString();
    expect($toon)->toContain('key');
});

test('encodes data passed directly', function () {
    $manager = new ToonManager();
    $helper = new ToonHelper($manager);

    $toon = $helper->encode(['key' => 'value']);

    expect($toon)->toBeString();
    expect($toon)->toContain('key');
});

test('decodes toon with fluent interface', function () {
    $manager = new ToonManager();
    $toon = $manager->encode(['key' => 'value']);
    $helper = new ToonHelper($manager, $toon);

    $data = $helper->decode();

    expect($data)->toBe(['key' => 'value']);
});

test('decodes toon passed directly', function () {
    $manager = new ToonManager();
    $toon = $manager->encode(['key' => 'value']);
    $helper = new ToonHelper($manager);

    $data = $helper->decode($toon);

    expect($data)->toBe(['key' => 'value']);
});

test('throws exception when encoding non-array', function () {
    $manager = new ToonManager();
    $helper = new ToonHelper($manager, 'string');

    expect(fn () => $helper->encode())->toThrow(InvalidArgumentException::class);
});

test('throws exception when decoding non-string', function () {
    $manager = new ToonManager();
    $helper = new ToonHelper($manager, ['array']);

    expect(fn () => $helper->decode())->toThrow(InvalidArgumentException::class);
});

test('converts eloquent model to toon', function () {
    $manager = new ToonManager();
    $user = User::create(['name' => 'Alice', 'email' => 'alice@example.com']);
    $helper = new ToonHelper($manager, $user);

    $toon = $helper->fromEloquent();

    expect($toon)->toBeString();
    expect($toon)->toContain('name');
});

test('converts eloquent model with relations', function () {
    $manager = new ToonManager();
    $user = User::create(['name' => 'Alice', 'email' => 'alice@example.com']);
    $helper = new ToonHelper($manager, $user);

    $toon = $helper->fromEloquent(null, ['posts']);

    expect($toon)->toBeString();
});

test('converts eloquent collection to toon', function () {
    $manager = new ToonManager();
    User::create(['name' => 'Alice', 'email' => 'alice@example.com']);
    $users = User::all();
    $helper = new ToonHelper($manager, $users);

    $toon = $helper->fromEloquentCollection();

    expect($toon)->toBeString();
});

test('converts query builder to toon', function () {
    $manager = new ToonManager();
    User::create(['name' => 'Alice', 'email' => 'alice@example.com']);
    $query = User::query();
    $helper = new ToonHelper($manager, $query);

    $toon = $helper->fromQueryBuilder();

    expect($toon)->toBeString();
});

test('converts collection to toon', function () {
    $manager = new ToonManager();
    $collection = collect([['id' => 1, 'name' => 'Alice']]);
    $helper = new ToonHelper($manager, $collection);

    $toon = $helper->fromCollection();

    expect($toon)->toBeString();
});

test('encodes for llm', function () {
    $manager = new ToonManager();
    $helper = new ToonHelper($manager, ['users' => [['id' => 1, 'name' => 'Alice']]]);

    $toon = $helper->forLlm();

    expect($toon)->toBeString();
    expect($toon)->not->toBeEmpty();
});

test('decodes from llm', function () {
    $manager = new ToonManager();
    $toon = <<<'TOON'
users[1]{id,name}:
  1,Alice
TOON;
    $helper = new ToonHelper($manager, $toon);

    $data = $helper->fromLlm();

    expect($data)->toBeArray();
    expect($data['users'])->toHaveCount(1);
});

test('decodes from llm with validation', function () {
    $manager = new ToonManager();
    $toon = <<<'TOON'
users[1]{id,name}:
  1,Alice
TOON;
    $helper = new ToonHelper($manager, $toon);

    $result = $helper->fromLlmWithValidation();

    expect($result)->toHaveKeys(['data', 'valid', 'errors']);
    expect($result['valid'])->toBeTrue();
});

test('validates toon string', function () {
    $manager = new ToonManager();
    $toon = $manager->encode(['users' => [['id' => 1]]]);
    $helper = new ToonHelper($manager, $toon);

    $validation = $helper->validate();

    expect($validation['valid'])->toBeTrue();
});

test('converts toon to json', function () {
    $manager = new ToonManager();
    $toon = $manager->encode(['key' => 'value']);
    $helper = new ToonHelper($manager, $toon);

    $json = $helper->toJson();

    expect($json)->toBeString();
    $data = json_decode($json, true);
    expect($data['key'])->toBe('value');
});

test('converts json to toon', function () {
    $manager = new ToonManager();
    $json = json_encode(['key' => 'value']);
    $helper = new ToonHelper($manager, $json);

    $toon = $helper->fromJson();

    expect($toon)->toBeString();
    expect($toon)->toContain('key');
});

test('converts toon to xml', function () {
    $manager = new ToonManager();
    $toon = $manager->encode(['key' => 'value']);
    $helper = new ToonHelper($manager, $toon);

    $xml = $helper->toXml();

    expect($xml)->toBeString();
    expect($xml)->toContain('<?xml');
});

test('converts xml to toon', function () {
    $manager = new ToonManager();
    $xml = '<?xml version="1.0"?><root><key>value</key></root>';
    $helper = new ToonHelper($manager, $xml);

    $toon = $helper->fromXml();

    expect($toon)->toBeString();
});

test('converts toon to yaml', function () {
    $manager = new ToonManager();
    $toon = $manager->encode(['key' => 'value']);
    $helper = new ToonHelper($manager, $toon);

    $yaml = $helper->toYaml();

    expect($yaml)->toBeString();
    expect($yaml)->toContain('key');
});

test('converts yaml to toon', function () {
    $manager = new ToonManager();
    $yaml = "key: value\n";
    $helper = new ToonHelper($manager, $yaml);

    $toon = $helper->fromYaml();

    expect($toon)->toBeString();
});

test('converts toon to csv', function () {
    $manager = new ToonManager();
    $toon = $manager->encode(['users' => [['id' => 1, 'name' => 'Alice']]]);
    $helper = new ToonHelper($manager, $toon);

    $csv = $helper->toCsv();

    expect($csv)->toBeString();
    expect($csv)->toContain('id,name');
});

test('converts csv to toon', function () {
    $manager = new ToonManager();
    $csv = "id,name\n1,Alice";
    $helper = new ToonHelper($manager, $csv);

    $toon = $helper->fromCsv();

    expect($toon)->toBeString();
});

test('converts toon to xlsx', function () {
    $manager = new ToonManager();
    $toon = $manager->encode(['users' => [['id' => 1, 'name' => 'Alice']]]);
    $helper = new ToonHelper($manager, $toon);

    $xlsx = $helper->toXlsx();

    expect($xlsx)->toBeString();
    expect($xlsx)->not->toBeEmpty();
});

test('converts xlsx to toon', function () {
    $manager = new ToonManager();
    $data = [['id' => 1, 'name' => 'Alice']];
    $xlsxBase64 = \LaravelPlus\Toon\Converters\XlsxConverter::arrayToXlsx($data);
    $helper = new ToonHelper($manager, $xlsxBase64);

    $toon = $helper->fromXlsx();

    expect($toon)->toBeString();
});

test('creates prompt builder', function () {
    $manager = new ToonManager();
    $helper = new ToonHelper($manager);

    $builder = $helper->prompt();

    expect($builder)->toBeInstanceOf(\LaravelPlus\Toon\Llm\PromptBuilder::class);
});

test('throws exception for invalid input types', function () {
    $manager = new ToonManager();
    $helper = new ToonHelper($manager, 'invalid');

    expect(fn () => $helper->fromEloquent())->toThrow(InvalidArgumentException::class);
    expect(fn () => $helper->fromEloquentCollection())->toThrow(InvalidArgumentException::class);
    expect(fn () => $helper->fromQueryBuilder())->toThrow(InvalidArgumentException::class);
    expect(fn () => $helper->fromCollection())->toThrow(InvalidArgumentException::class);
});

