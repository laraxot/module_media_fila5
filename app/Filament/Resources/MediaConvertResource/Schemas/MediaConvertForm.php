<?php

declare(strict_types=1);

namespace Modules\Media\Filament\Resources\MediaConvertResource\Schemas;

use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

class MediaConvertForm extends XotBaseResourceForm
{
    /**
<<<<<<< HEAD
=======
     * Campi del form di conversione con etichette italiane da lang/it/media_convert_form.php.
     *
     * @see Modules/Media/docs/manuals/manuale-utente.md
     *
>>>>>>> laraxot/dev
     * @return array<string, Component>
     */
    public function getFormSchema(): array
    {
        return [
            'format' => Radio::make('format')
<<<<<<< HEAD
=======
                ->label(__('media::media_convert_form.fields.format.label'))
>>>>>>> laraxot/dev
                ->options([
                    'webm' => 'webm',
                    // 'webm02' => 'webm02',
                ])
                ->inline()
                ->inlineLabel(false),
            // -----------------------------------
            'codec_video' => Radio::make('codec_video')
<<<<<<< HEAD
=======
                ->label(__('media::media_convert_form.fields.codec_video.label'))
>>>>>>> laraxot/dev
                ->options([
                    'libvpx-vp9' => 'libvpx-vp9',
                    'libvpx-vp8' => 'libvpx-vp8',
                ])
                ->inline()
                ->inlineLabel(false),
            'codec_audio' => Radio::make('codec_audio')
<<<<<<< HEAD
=======
                ->label(__('media::media_convert_form.fields.codec_audio.label'))
>>>>>>> laraxot/dev
                ->options([
                    'copy' => 'copy',
                    'libvorbis' => 'libvorbis',
                ])
                ->inline()
                ->inlineLabel(false),
            'preset' => Radio::make('preset')
<<<<<<< HEAD
=======
                ->label(__('media::media_convert_form.fields.preset.label'))
>>>>>>> laraxot/dev
                ->options([
                    'fast' => 'fast',
                    'ultrafast' => 'ultrafast',
                ])
                ->inline()
                ->inlineLabel(false),
<<<<<<< HEAD
            'bitrate' => TextInput::make('bitrate'),
            'width' => TextInput::make('width')->numeric(),
            'height' => TextInput::make('height')->numeric(),
            'threads' => TextInput::make('threads'),
            'speed' => TextInput::make('speed'),
        ];

=======
            'bitrate' => TextInput::make('bitrate')->label(__('media::media_convert_form.fields.bitrate.label')),
            'width' => TextInput::make('width')->numeric()->label(__('media::media_convert_form.fields.width.label')),
            'height' => TextInput::make('height')->numeric()->label(__('media::media_convert_form.fields.height.label')),
            'threads' => TextInput::make('threads')->label(__('media::media_convert_form.fields.threads.label')),
            'speed' => TextInput::make('speed')->label(__('media::media_convert_form.fields.speed.label')),
        ];
>>>>>>> laraxot/dev
    }
}
