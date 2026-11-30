<?php

use App\Models\User;
use Illuminate\Support\Str;

it('keeps a supplied uuid on users', function () {
    $id = (string) Str::uuid();

    $user = User::factory()->create(['id' => $id]);

    expect($user->id)->toBe($id);
    $this->assertDatabaseHas('users', ['id' => $id]);
});

it('generates a uuid when none is supplied', function () {
    $user = User::factory()->create();

    expect(Str::isUuid($user->id))->toBeTrue();
});

it('rejects a non-uuid primary key', function () {
    User::factory()->create(['id' => 'not-a-uuid']);
})->throws(InvalidArgumentException::class);

it('has no registration route', function () {
    $this->get('/register')->assertNotFound();
});