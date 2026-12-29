<?php

declare(strict_types=1);

namespace Modules\Media\Filament\Resources\MediaResource\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Number;
use Modules\Media\Filament\Resources\MediaResource;
use Modules\Media\Models\Media;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Webmozart\Assert\Assert;

use function is_numeric;
use function is_string;

class MediaTable extends XotBaseResourceTable
{
    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')->searchable()->sortable()->wrap(),
            'file_name' => TextColumn::make('file_name')->searchable()->sortable()->limit(40)
                ->tooltip(static fn (Media $record): string => $record->file_name),
            'mime_type' => TextColumn::make('mime_type')->searchable()->sortable()->badge()->color('gray'),
            'size' => TextColumn::make('size')->sortable()
                ->formatStateUsing(static fn (mixed $state): string => Number::fileSize(is_numeric($state) ? (int) $state : 0)),
            'collection_name' => TextColumn::make('collection_name')->searchable()->sortable(),
            'model_type' => TextColumn::make('model_type')->searchable()->sortable()
                ->formatStateUsing(static fn (string $state): string => class_basename($state)),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable(),
            'model_id' => TextColumn::make('model_id')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: true),
            'disk' => TextColumn::make('disk')->sortable()->toggleable(isToggledHiddenByDefault: true),
            'order_column' => TextColumn::make('order_column')->sortable()->toggleable(isToggledHiddenByDefault: true),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            'id' => IDColumn::make('id')->sortable()->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * @return array<string, BaseFilter>
     */
    public function getTableFilters(): array
    {
        return [
            'collection_name' => SelectFilter::make('collection_name')
                ->label(__('media::media.filters.collection_name.label'))->options(
                    self::getDistinctOptions('collection_name'),
                ),
            'mime_type' => SelectFilter::make('mime_type')
                ->label(__('media::media.filters.mime_type.label'))->options(
                    self::getDistinctOptions('mime_type'),
                ),
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function getDistinctOptions(string $column): array
    {
        // Tabella media non ancora migrata (installazione/test): il filtro
        // resta senza opzioni invece di far fallire la lista con un 500.
        if (! Schema::hasTable('media')) {
            return [];
        }

        $options = [];
        foreach (Media::query()->distinct()->pluck($column) as $value) {
            // mime_type e' nullable: i valori non stringa non sono opzioni valide del filtro
            if (is_string($value)) {
                $options[$value] = $value;
            }
        }

        return $options;
    }

    /**
     * @return array<string, Action|ActionGroup>
     */
    public function getTableActions(): array
    {
        return [
            'view' => ViewAction::make()->iconButton()->tooltip(__('media::media.actions.view.label')),
            'view_attachment' => Action::make('view_attachment')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->iconButton()
                ->tooltip(__('media::media.actions.view_attachment.label'))
                ->url(static fn (Media $record): string => $record->getUrl())
                ->openUrlInNewTab(true),
            'download' => Action::make('download_attachment')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->iconButton()
                ->tooltip(__('media::media.actions.download_attachment.label'))
                ->action(static function (Media $record): BinaryFileResponse {
                    $filePath = $record->getPath();
                    Assert::string($filePath, 'getPath must return string');
                    Assert::string($record->file_name, 'file_name must be string');

                    return response()->download($filePath, $record->file_name);
                }),
            'more' => ActionGroup::make([
                // La conversione produce un video WebM: su immagini e documenti non ha niente da fare.
                'convert' => Action::make('convert')
                    ->icon('media-convert')
                    ->color('gray')
                    ->grouped()
                    ->visible(static fn (Media $record): bool => $record->isVideo())
                    ->url(static function (Media $record): string {
                        Assert::string($res = MediaResource::getUrl('convert', ['record' => $record]));

                        return $res;
                    })
                    ->openUrlInNewTab(true),
                'delete' => DeleteAction::make()->grouped()->requiresConfirmation(),
            ]),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('media::media.table.empty_heading'))
            ->emptyStateDescription(__('media::media.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
