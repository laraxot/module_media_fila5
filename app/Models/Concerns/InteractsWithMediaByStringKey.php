<?php

declare(strict_types=1);

namespace Modules\Media\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Media\Models\Media;
use Modules\Media\Models\Relations\MorphManyByStringKey;
use Spatie\MediaLibrary\InteractsWithMedia;
use Webmozart\Assert\Assert;

/**
 * `InteractsWithMedia` per i modelli con chiave intera: `media.model_id` è una stringa.
 *
 * @phpstan-require-extends Model
 */
trait InteractsWithMediaByStringKey
{
    use InteractsWithMedia;

    /**
     * @return MorphMany<Media, $this>
     */
    public function media(): MorphMany
    {
        $mediaModel = $this->getMediaModel();
        Assert::isAOf($mediaModel, Media::class);

        return MorphManyByStringKey::between($this, $mediaModel, 'model');
    }
}
