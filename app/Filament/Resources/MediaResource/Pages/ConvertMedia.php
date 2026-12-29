<?php

declare(strict_types=1);

namespace Modules\Media\Filament\Resources\MediaResource\Pages;

/**
 * Pagina aperta da «Converti»: stessa scheda di ViewMedia, con il riquadro che avvia la conversione.
 * Prima era intitolata «Visualizza» e non conteneva alcun comando per convertire.
 */
class ConvertMedia extends ViewMedia
{
    public function getTitle(): string
    {
        return __('media::convert_page.title');
    }
}
