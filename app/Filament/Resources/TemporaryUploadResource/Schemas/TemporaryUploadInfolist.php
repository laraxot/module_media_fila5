<?php

declare(strict_types=1);

namespace Modules\Media\Filament\Resources\TemporaryUploadResource\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Illuminate\Support\Number;
use Modules\Media\Filament\Resources\TemporaryUploadResource\Tables\TemporaryUploadsTable;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

use function is_numeric;

class TemporaryUploadInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'file_name' => TextEntry::make('file_name'),
            'mime_type' => TextEntry::make('mime_type'),
            'file_size' => TextEntry::make('file_size')
                ->formatStateUsing(static fn (mixed $state): string => Number::fileSize(is_numeric($state) ? (int) $state : 0)),
            'status' => TextEntry::make('status')
                ->badge()
                ->formatStateUsing(static fn (string $state): string => TemporaryUploadsTable::statusLabel($state)),
            'user_id' => TextEntry::make('user_id'),
            'session_id' => TextEntry::make('session_id'),
            'id' => TextEntry::make('id'),
        ];
    }
}
