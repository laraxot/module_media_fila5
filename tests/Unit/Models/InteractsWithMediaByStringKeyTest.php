<?php

declare(strict_types=1);

namespace Modules\Media\Tests\Unit\Models;

use Modules\Media\Tests\Fixtures\IntegerKeyMediaOwnerStub;
use Modules\Media\Tests\TestCase;

uses(TestCase::class)->group('no-media-db');

/*
 * PostgreSQL non confronta `varchar` con `integer`: con la chiave intera gli allegati si cercano sempre come testo.
 */
it('looks up the media of an integer key as text', function (): void {
    $owner = (new IntegerKeyMediaOwnerStub)->forceFill(['id' => 7]);

    expect($owner->media()->getBindings())->toContain('7')->not->toContain(7);
});

it('eager loads the media with text bindings instead of raw integers', function (): void {
    $relation = IntegerKeyMediaOwnerStub::query()->getRelation('media');
    $relation->addEagerConstraints([(new IntegerKeyMediaOwnerStub)->forceFill(['id' => 7])]);

    expect($relation->getQuery()->toSql())->toContain('in (?)')
        ->and($relation->getQuery()->getQuery()->getBindings())->toContain('7')->not->toContain(7);
});

it('casts the integer key when counting the media', function (): void {
    $sql = strtolower(IntegerKeyMediaOwnerStub::query()->withCount('media')->toSql());

    expect($sql)->toMatch('/cast\(.+id. as (char|varchar)\) = /');
});
