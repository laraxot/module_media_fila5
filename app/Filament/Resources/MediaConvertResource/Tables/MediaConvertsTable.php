<?php

declare(strict_types=1);

namespace Modules\Media\Filament\Resources\MediaConvertResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Gate;
use Modules\Media\Actions\Video\ConvertVideoByMediaConvertAction;
use Modules\Media\Datas\ConvertData;
use Modules\Media\Models\MediaConvert;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;
use Spatie\QueueableAction\ActionJob;

use function app;
use function dispatch;

class MediaConvertsTable extends XotBaseResourceTable
{
    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'format' => TextColumn::make('format')->badge()->color('gray')->placeholder('—'),
            'codec_video' => TextColumn::make('codec_video')->placeholder('—'),
            'codec_audio' => TextColumn::make('codec_audio')->placeholder('—'),
            'percentage' => TextColumn::make('percentage')->suffix(' %')->placeholder('—'),
            'created_at' => TextColumn::make('created_at')->dateTime(),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->toggleable(isToggledHiddenByDefault: true),
            'id' => IDColumn::make('id')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * @return array<string, BaseFilter>
     */
    public function getTableFilters(): array
    {
        return [
            'format' => SelectFilter::make('format')->label(__('media::media_converts.filters.format.label'))->options(static fn (): array => self::distinctOptions('format')),
            'codec_video' => SelectFilter::make('codec_video')->label(__('media::media_converts.filters.codec_video.label'))->options(static fn (): array => self::distinctOptions('codec_video')),
            'codec_audio' => SelectFilter::make('codec_audio')->label(__('media::media_converts.filters.codec_audio.label'))->options(static fn (): array => self::distinctOptions('codec_audio')),
        ];
    }

    /**
     * @return array<string, Action|ActionGroup>
     */
    public function getTableActions(): array
    {
        return [
            'view' => ViewAction::make()->iconButton()->tooltip(__('media::media_converts.actions.view.label')),
            'edit' => EditAction::make()->iconButton()->tooltip(__('media::media_converts.actions.edit.label')),
            'convert' => Action::make('convert')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->iconButton()
                ->tooltip(__('media::media_converts.actions.convert.label'))
                ->authorize('update')
                ->action(function (MediaConvert $record): void {
                    Gate::authorize('update', $record);

                    $record->update(['percentage' => 0]);
                    $data = ConvertData::from([
                        'file' => $record->file,
                        'disk' => $record->disk,
                    ]);
                    // `QueueableAction::onQueue()` restituisce una classe anonima non tipizzata:
                    // PHPStan la vede `mixed` e ogni chiamata su di essa e' un errore. Il job
                    // che quel proxy costruisce e' pubblico, quindi lo si accoda direttamente.
                    dispatch(new ActionJob(app(ConvertVideoByMediaConvertAction::class), [$data, $record]));
                }),
        ];
    }

    /**
     * @return array<string, BulkAction>
     */
    public function getTableBulkActions(): array
    {
        return [
            'delete' => DeleteBulkAction::make(),
        ];
    }

    /**
     * Valori presenti in colonna. Una conversione in coda non ha ancora formato ne' codec: un'opzione vuota
     * manda in errore 500 tutta la pagina.
     *
     * @return array<int|string, mixed>
     */
    private static function distinctOptions(string $column): array
    {
        return MediaConvert::query()
            ->whereNotNull($column)
            ->where($column, '!=', '')
            ->distinct()
            ->pluck($column, $column)
            ->all();
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('media::media_converts.table.empty_heading'))
            ->emptyStateDescription(__('media::media_converts.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
