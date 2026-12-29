<?php

declare(strict_types=1);
/**
 * @see https://github.com/protonemedia/laravel-ffmpeg
 */

namespace Modules\Media\Actions;

use Spatie\QueueableAction\QueueableAction;

/**
 * @see docs/contracts/operazioni-generali.md
 *
 * @contract docs/contracts/operazioni-generali.md
 */
class AttachMediaAction
{
    use QueueableAction;
}
