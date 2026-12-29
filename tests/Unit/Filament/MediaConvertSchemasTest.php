<?php

declare(strict_types=1);

namespace Modules\Media\Tests\Unit\Filament;

use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Gate;
use Mockery;
use Modules\Media\Filament\Resources\MediaConvertResource\Schemas\MediaConvertForm;
use Modules\Media\Filament\Resources\MediaConvertResource\Tables\MediaConvertsTable;
use Modules\Media\Models\MediaConvert;
use Modules\Media\Tests\TestCase;
use PHPUnit\Framework\Assert;

/*
 * Contratto dello schema Filament di MediaConvert: quali chiavi espone il form e
 * quali colonne/azioni la tabella. Nessuna query: i filtri della tabella
 * (`getTableFilters()`, che fa `MediaConvert::distinct()`) restano fuori di
 * proposito, sono l'unico punto che tocca il database.
 */

uses(TestCase::class)->group('no-media-db');

test('the form exposes one component per conversion parameter', function (): void {
    $schema = TestCase::flattenSections((new MediaConvertForm)->getFormSchema());

    Assert::assertSame(
        ['format', 'codec_video', 'codec_audio', 'preset', 'bitrate', 'width', 'height', 'threads', 'speed'],
        array_keys($schema),
    );

    // le chiavi dell'array e i nomi dei componenti non devono divergere
    foreach ($schema as $key => $component) {
        Assert::assertInstanceOf(Field::class, $component);
        Assert::assertSame($key, $component->getName());
    }
});

test('codec and preset are radio choices, sizes are text inputs', function (): void {
    $schema = TestCase::flattenSections((new MediaConvertForm)->getFormSchema());

    foreach (['format', 'codec_video', 'codec_audio', 'preset'] as $key) {
        Assert::assertInstanceOf(Radio::class, $schema[$key]);
    }

    foreach (['bitrate', 'width', 'height', 'threads', 'speed'] as $key) {
        Assert::assertInstanceOf(TextInput::class, $schema[$key]);
    }
});

test('the video codec offers both vp9 and vp8', function (): void {
    $codec = TestCase::flattenSections((new MediaConvertForm)->getFormSchema())['codec_video'];
    Assert::assertInstanceOf(Radio::class, $codec);

    Assert::assertSame(
        ['libvpx-vp9' => 'libvpx-vp9', 'libvpx-vp8' => 'libvpx-vp8'],
        $codec->getOptions(),
    );
});

test('la tabella mostra formato, codec e avanzamento; date di modifica e ID restano nascosti', function (): void {
    $columns = (new MediaConvertsTable)->getTableColumns();

    Assert::assertSame(['format', 'codec_video', 'codec_audio', 'percentage', 'created_at', 'updated_at', 'id'], array_keys($columns));
    Assert::assertTrue($columns['id']->isToggledHiddenByDefault());

    foreach ($columns as $key => $column) {
        Assert::assertInstanceOf(TextColumn::class, $column);
        Assert::assertSame($key, $column->getName());
    }
});

test('the table exposes bulk actions keyed by name', function (): void {
    $bulk = (new MediaConvertsTable)->getTableBulkActions();

    Assert::assertNotSame([], $bulk);
    Assert::assertArrayHasKey('delete', $bulk);
    Assert::assertInstanceOf(DeleteBulkAction::class, $bulk['delete']);

    foreach ($bulk as $key => $action) {
        Assert::assertIsString($key);
        Assert::assertInstanceOf(BulkAction::class, $action);
        Assert::assertSame($key, $action->getName());
    }
});

test('conversion requires update authorization before changing the record', function (): void {
    $action = (new MediaConvertsTable)->getTableActions()['convert'];
    Assert::assertInstanceOf(Action::class, $action);
    $callback = $action->getActionFunction();
    Assert::assertNotNull($callback);

    $record = Mockery::mock(MediaConvert::class);
    TestCase::mockExpectation($record, 'update')->never();
    Gate::shouldReceive('authorize')->once()->with('update', $record)->andThrow(AuthorizationException::class);

    expect(fn () => $callback($record))->toThrow(AuthorizationException::class);
});
