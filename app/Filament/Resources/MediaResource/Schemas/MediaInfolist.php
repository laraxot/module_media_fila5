<?php

declare(strict_types=1);

namespace Modules\Media\Filament\Resources\MediaResource\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Illuminate\Support\Number;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceInfolist;

use function is_numeric;

class MediaInfolist extends XotBaseResourceInfolist
{
    /**
     * @return array<string, Component>
     */
    public function getInfolistSchema(): array
    {
        return [
            'name' => TextEntry::make('name'),
            'file_name' => TextEntry::make('file_name'),
            'mime_type' => TextEntry::make('mime_type'),
            'size' => TextEntry::make('size')
                ->formatStateUsing(static fn (mixed $state): string => Number::fileSize(is_numeric($state) ? (int) $state : 0)),
            'collection_name' => TextEntry::make('collection_name'),
            'disk' => TextEntry::make('disk'),
            'model_type' => TextEntry::make('model_type')
                ->formatStateUsing(static fn (string $state): string => class_basename($state)),
            'model_id' => TextEntry::make('model_id'),
            'uuid' => TextEntry::make('uuid'),
            'id' => TextEntry::make('id'),
        ];
    }
}
