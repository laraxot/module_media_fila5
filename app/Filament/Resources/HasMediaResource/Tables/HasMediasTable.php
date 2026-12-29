<?php

declare(strict_types=1);

namespace Modules\Media\Filament\Resources\HasMediaResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class HasMediasTable extends XotBaseResourceTable
{
    /**
     * @return array<int|string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'id' => IDColumn::make('id')->sortable(),
            'name' => TextColumn::make('name')->searchable(),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable(),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('media::has_medias.table.empty_heading'))
            ->emptyStateDescription(__('media::has_medias.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
