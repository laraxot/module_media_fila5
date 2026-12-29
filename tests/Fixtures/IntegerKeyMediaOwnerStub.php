<?php

declare(strict_types=1);

namespace Modules\Media\Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;
use Modules\Media\Models\Concerns\InteractsWithMediaByStringKey;
use Spatie\MediaLibrary\HasMedia;

/** Modello a chiave intera con allegati: `media.model_id` e' una stringa. */
final class IntegerKeyMediaOwnerStub extends Model implements HasMedia
{
    use InteractsWithMediaByStringKey;

    protected $connection = 'media';

    protected $table = 'integer_key_media_owners';

    protected $guarded = [];
}
