<?php

test('plaintext says hello', function () {
    $this->get('/api/plaintext')
        ->assertOk()
        ->assertSeeText('Hello, World!')
        ->assertHeader('Content-Type', 'text/plain; charset=utf-8');
});

test('json says hello', function () {
    $this->getJson('/api/json')
        ->assertOk()
        ->assertExactJson(['message' => 'Hello, World!']);
});

test('the worlds table is seeded', function () {
    $this->assertDatabaseCount('worlds', 10000);

    $this->getJson('/api/worlds')
        ->assertOk()
        ->assertJsonCount(100)
        ->assertJsonPath('0.id', 1)
        ->assertJsonPath('0.randomNumber', 7920)
        ->assertJsonPath('99.id', 100)
        ->assertJsonPath('99.randomNumber', 1901);
});

test('db returns one world', function () {
    $world = $this->getJson('/api/db')->assertOk()->json();

    expect(array_keys($world))->toBe(['id', 'randomNumber']);
    expect($world['id'])->toBeBetween(1, 10000);
    expect($world['randomNumber'])->toBeBetween(1, 10000);
});

test('queries returns the requested count', function (string $query, int $count) {
    $this->getJson('/api/queries'.$query)->assertOk()->assertJsonCount($count);
})->with([
    ['?queries=20', 20],
    ['', 1],
    ['?queries=foo', 1],
    ['?queries=0', 1],
    ['?queries=501', 500],
]);
