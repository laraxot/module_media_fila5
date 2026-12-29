<?php

declare(strict_types=1);

return [
    'fields' => [
        'format' => [
            'label' => 'Formato',
        ],
        'codec_video' => [
            'label' => 'Codec video',
        ],
        'codec_audio' => [
            'label' => 'Codec audio',
        ],
        'preset' => [
            'label' => 'Preset',
        ],
        'bitrate' => [
            'label' => 'Bitrate',
        ],
        'width' => [
            'label' => 'Larghezza',
        ],
        'height' => [
            'label' => 'Altezza',
        ],
        'threads' => [
            'label' => 'Thread',
        ],
        'speed' => [
            'label' => 'Velocità',
        ],
    ],
    'sections' => [
        'encoding' => [
            'heading' => 'Codifica',
            'description' => 'Formato e codec del video prodotto.',
        ],
        'quality' => [
            'heading' => 'Qualità e dimensioni',
            'description' => 'Bitrate, dimensioni e risorse usate dalla conversione.',
        ],
    ],
];
