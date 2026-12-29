<?php

declare(strict_types=1);

namespace Modules\Media\Filament\Resources\TemporaryUploadResource\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Number;
use Modules\Media\Models\TemporaryUpload;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

use function is_numeric;
use function is_string;

class TemporaryUploadsTable extends XotBaseResourceTable
{
    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'file_name' => TextColumn::make('file_name')->searchable()->placeholder('—'),
            'mime_type' => TextColumn::make('mime_type')->placeholder('—')->toggleable(),
            'file_size' => TextColumn::make('file_size')->placeholder('—')->toggleable()
                ->formatStateUsing(static fn (mixed $state): string => Number::fileSize(is_numeric($state) ? (int) $state : 0)),
            'status' => TextColumn::make('status')->badge()
                ->formatStateUsing(static fn (string $state): string => self::statusLabel($state)),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable(),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->toggleable(isToggledHiddenByDefault: true),
            'id' => IDColumn::make('id')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * @return array<string, SelectFilter>
     */
    public function getTableFilters(): array
    {
        // la tabella temporary_uploads non ha la colonna "folder" (migrazione 2026_01_18): il filtro dava 500
        return [
            // La tabella temporary_uploads non ha una colonna "folder" (il filtro precedente dava errore 500):
            // si filtra per stato dell'upload.
            'status' => SelectFilter::make('status')
                ->label(__('media::temporary_uploads.filters.status.label'))->options(
                    static fn (): array => TemporaryUpload::query()->distinct()->whereNotNull('status')->pluck('status', 'status')
                        ->map(static fn (mixed $status): string => self::statusLabel(is_string($status) ? $status : ''))->all(),
                ),
            'mime_type' => SelectFilter::make('mime_type')
                ->label(__('media::temporary_uploads.filters.mime_type.label'))
                ->options(static fn (): array => TemporaryUpload::query()->distinct()->whereNotNull('mime_type')->orderBy('mime_type')->pluck('mime_type', 'mime_type')->toArray())
                ->multiple(),
        ];
    }

    /**
     * @return array<string, ViewAction|EditAction|DeleteAction>
     */
    public function getTableActions(): array
    {
        return [
            'view' => ViewAction::make()->iconButton()->tooltip(__('media::temporary_uploads.actions.view.label')),
            'edit' => EditAction::make()->iconButton()->tooltip(__('media::temporary_uploads.actions.edit.label')),
            'delete' => DeleteAction::make()->iconButton()->tooltip(__('media::temporary_uploads.actions.delete.label')),
        ];
    }

    /**
     * @return array<string, DeleteBulkAction>
     */
    public function getTableBulkActions(): array
    {
        return [
            'delete' => DeleteBulkAction::make(),
        ];
    }

    /** Nome leggibile dello stato; uno stato senza traduzione resta com'e'. */
    public static function statusLabel(string $status): string
    {
        $key = 'media::temporary_uploads.options.status.'.$status;

        return Lang::has($key) ? Lang::string($key) : $status;
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('media::temporary_uploads.table.empty_heading'))
            ->emptyStateDescription(__('media::temporary_uploads.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
