<?php

use App\Models\Assignment;
use App\Models\AttendanceEvent;
use App\Models\Card;
use App\Models\Device;
use App\Models\Evidence;
use App\Models\FraudFlag;
use App\Models\Intern;
use App\Models\Notification;
use App\Models\RemoteCheckIn;
use App\Models\ReviewDecision;
use App\Models\Site;
use Illuminate\Support\Str;

it('persists one row of each prototype table from its factory', function (string $model) {
    $row = $model::factory()->create();

    expect(Str::isUuid($row->id))->toBeTrue();
    expect($model::query()->whereKey($row->id)->exists())->toBeTrue();
})->with([
    Device::class,
    Intern::class,
    Site::class,
    Assignment::class,
    Card::class,
    AttendanceEvent::class,
    RemoteCheckIn::class,
    Evidence::class,
    ReviewDecision::class,
    FraudFlag::class,
    Notification::class,
]);

it('stores a phone-created id unchanged', function () {
    $id = (string) Str::uuid();

    $intern = Intern::factory()->create(['id' => $id]);

    expect($intern->fresh()->id)->toBe($id);
});

it('rejects a non-uuid primary key on a prototype model', function () {
    Intern::factory()->create(['id' => 'not-a-uuid']);
})->throws(InvalidArgumentException::class);

it('defaults a new card to CHECKED_OUT', function () {
    expect(Card::factory()->create()->fresh()->status)->toBe('CHECKED_OUT');
});

it('hides the pin hash when an intern is serialized', function () {
    $intern = Intern::factory()->create();

    expect($intern->toArray())->not->toHaveKey('pin_hash');
});

it('soft deletes a synced row', function () {
    $site = Site::factory()->create();

    $site->delete();

    expect(Site::query()->whereKey($site->id)->exists())->toBeFalse();
    expect(Site::withTrashed()->find($site->id)->deleted_at)->not->toBeNull();
});

it('keeps millisecond precision on timestamps', function () {
    $site = Site::factory()->create();
    $site->forceFill(['updated_at' => '2026-11-20 10:00:00.123'])->saveQuietly();

    expect($site->fresh()->updated_at->format('v'))->toBe('123');
});