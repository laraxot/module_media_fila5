<?php

declare(strict_types=1);
/**
 * @see https://github.com/protonemedia/laravel-ffmpeg
 */

namespace Modules\Media\Actions\Video;

use Spatie\QueueableAction\QueueableAction;

<<<<<<< HEAD
=======
/**
 * @see docs/contracts/get-video-screenshot-action.md
 *
 * @contract docs/contracts/get-video-screenshot-action.md
 */
>>>>>>> laraxot/dev
class GetVideoScreenshotAction
{
    use QueueableAction;

    /**
     * The number of seconds to wait before retrying the action.
     *
     * @var array<int>|int
     */
    public $backoff = 3;
}
