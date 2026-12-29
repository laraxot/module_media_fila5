<?php

declare(strict_types=1);
/**
 * @see https://github.com/protonemedia/laravel-ffmpeg
 * Azione per convertire un video utilizzando il modello MediaConvert.
 */

namespace Modules\Media\Actions\Video;

use Modules\Media\Datas\ConvertData;
use Modules\Media\Models\MediaConvert;
use Spatie\QueueableAction\QueueableAction;

/**
 * Classe per convertire video utilizzando MediaConvert e tenere traccia del progresso.
 *
 * @see docs/contracts/video.md
 * @see docs/stories/0019-video-convert-phpstan-ignore.story.md
 *
 * @contract docs/contracts/video.md
 */
class ConvertVideoByMediaConvertAction
{
    use QueueableAction;

    /** Un solo tentativo: un secondo giro rifarebbe la conversione da capo. */
    public int $tries = 1;

    /**
     * Il limite del worker `database` (retry_after 90), scritto qui (#1343). Un video lungo lo supera e la conversione
     * si interrompe: per quei video serve una connessione dedicata con retry_after piu' alto.
     */
    public int $timeout = 60;

    public function __construct(
        private readonly ConvertVideoByConvertDataAction $converter = new ConvertVideoByConvertDataAction,
    ) {
    }

    /**
     * Converte nel percorso `$record->converted_file`, registra il progresso e la fine (`percentage = 100`).
     *
     * @see docs/stories/0019-video-convert-phpstan-ignore.story.md
     */
    public function execute(ConvertData $data, MediaConvert $record): string
    {
        $file_new = $this->converter->convert(
            $data,
            static fn (): ?string => $record->converted_file,
            static function (float $percentage, float $remaining, float $rate) use ($record): void {
                $record->update([
                    'percentage' => $percentage,
                    'remaining' => $remaining,
                    'rate' => $rate,
                ]);
            },
        );

        // `onProgress` non scatta a 100 e `media_converts` non ha la colonna `status`.
        $record->update([
            'percentage' => 100,
        ]);

        return $file_new;
    }
}
