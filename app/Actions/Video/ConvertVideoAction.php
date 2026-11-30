<?php

/**
 * @see https://github.com/protonemedia/laravel-ffmpeg
 */

declare(strict_types=1);

namespace Modules\Media\Actions\Video;

use FFMpeg\Format\Video\X264;
<<<<<<< HEAD
use Modules\Media\Actions\Ffmpeg\ResolveMediaExporterAction;
=======
use Modules\Media\Actions\Ffmpeg\GetMediaExporterAction;
>>>>>>> laraxot/dev
use Modules\Media\Actions\Storage\GetFilesystemAdapterAction;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;
use Spatie\QueueableAction\QueueableAction;

<<<<<<< HEAD
=======
/**
 * @see docs/contracts/convert-video-action.md
 *
 * @contract docs/contracts/convert-video-action.md
 */
>>>>>>> laraxot/dev
class ConvertVideoAction
{
    use QueueableAction;

    /**
     * Execute the action.
     */
    public function execute(string $disk_mp4, string $file_mp4, string $file_new): string
    {
        $media = FFMpeg::fromDisk($disk_mp4);

        $openedMedia = $media->open($file_mp4);

        $exportedMedia = $openedMedia->export();

        $format = new X264;
        $format->setKiloBitrate(1000);

<<<<<<< HEAD
        $formattedMedia = app(ResolveMediaExporterAction::class)->execute(
=======
        $formattedMedia = app(GetMediaExporterAction::class)->execute(
>>>>>>> laraxot/dev
            $exportedMedia->toDisk($disk_mp4)
        )->inFormat($format);
        $formattedMedia->save($file_new);

        return app(GetFilesystemAdapterAction::class)->execute($disk_mp4)->url($file_new);
    }
}
