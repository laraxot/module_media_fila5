<?php

declare(strict_types=1);

namespace Modules\Media\Actions\Documents;

use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Modules\Media\Models\Document;
use Spatie\QueueableAction\QueueableAction;

/**
 * Indirizzo per aprire un documento: firmato e valido pochi minuti. I documenti di una ditta (assicurazioni, idoneita'
 * sanitarie, contratti) non devono avere un indirizzo pubblico e indovinabile.
 */
final class GetDocumentUrlAction
{
    use QueueableAction;

    private const int MINUTES = 10;

    public function execute(?Document $document): ?string
    {
        $path = trim((string) $document?->path);
        if ($document === null || $path === '') {
            return null;
        }

        $disk = Storage::disk($document->disk ?: null);
        if (! $disk instanceof FilesystemAdapter || ! $disk->exists($path)) {
            return null;
        }

        return $disk->providesTemporaryUrls()
            ? $disk->temporaryUrl($path, now()->addMinutes(self::MINUTES))
            // Solo i file caricati prima, quando il disco era pubblico.
            : $disk->url($path);
    }
}
