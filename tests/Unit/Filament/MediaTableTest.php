<?php

declare(strict_types=1);

namespace Modules\Media\Tests\Unit\Filament;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Tables\Columns\TextColumn;
use Modules\Media\Filament\Resources\MediaResource\Tables\MediaTable;
use Modules\Media\Models\Media;
use Modules\Media\Tests\TestCase;
use PHPUnit\Framework\Assert;

/*
 * Colonne e azioni della tabella Media. `getTableFilters()` resta fuori: e' l'unico
 * metodo che interroga il database (`Media::distinct()`), e questo file non apre
 * connessioni.
 */

uses(TestCase::class)->group('no-media-db');

test('the table exposes the media columns in a stable order', function (): void {
    $columns = (new MediaTable)->getTableColumns();

    Assert::assertSame([
        'name',
        'file_name',
        'mime_type',
        'size',
        'collection_name',
        'model_type',
        'created_at',
        'model_id',
        'disk',
        'order_column',
        'updated_at',
        'id',
    ], array_keys($columns));
});

test('every column is a text column named after its own key', function (): void {
    foreach ((new MediaTable)->getTableColumns() as $key => $column) {
        Assert::assertInstanceOf(TextColumn::class, $column, $key);
        Assert::assertSame($key, $column->getName());
    }
});

test('the searchable columns are the descriptive ones, not the numeric ones', function (): void {
    $columns = (new MediaTable)->getTableColumns();

    foreach (['name', 'file_name', 'mime_type', 'collection_name', 'model_type', 'model_id'] as $key) {
        Assert::assertTrue($columns[$key]->isSearchable(), "{$key} dovrebbe essere ricercabile");
    }

    foreach (['id', 'disk', 'size', 'order_column'] as $key) {
        Assert::assertFalse($columns[$key]->isSearchable(), "{$key} non dovrebbe essere ricercabile");
    }
});

test('le colonne tecniche sono nascoste, quelle leggibili no', function (): void {
    $columns = (new MediaTable)->getTableColumns();

    foreach (['id', 'model_id', 'disk', 'order_column', 'updated_at'] as $key) {
        Assert::assertTrue($columns[$key]->isToggledHiddenByDefault(), $key);
    }

    foreach (['name', 'file_name', 'size', 'created_at'] as $key) {
        Assert::assertFalse($columns[$key]->isToggledHiddenByDefault(), $key);
    }
});

test('nella riga solo icone con descrizione, il resto nel menu', function (): void {
    $actions = (new MediaTable)->getTableActions();

    Assert::assertSame(['view', 'view_attachment', 'download', 'more'], array_keys($actions));

    foreach (['view', 'view_attachment', 'download'] as $key) {
        Assert::assertInstanceOf(Action::class, $actions[$key]);
        Assert::assertTrue($actions[$key]->isIconButton(), $key);
        Assert::assertNotEmpty($actions[$key]->getTooltip(), $key);
    }

    Assert::assertInstanceOf(ActionGroup::class, $actions['more']);
});

test('la conversione riguarda solo i video', function (): void {
    Assert::assertTrue((new Media(['mime_type' => 'video/mp4']))->isVideo());
    Assert::assertFalse((new Media(['mime_type' => 'image/png']))->isVideo());
    Assert::assertFalse((new Media)->isVideo());
});
