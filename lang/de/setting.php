<?php

declare(strict_types=1);

// SettingPage des Moduls (BaseSettingPage, Xot). Alle Schlüssel, die AutoLabelAction liest, stehen
// hier: Ohne sie erzeugt das erste Rendern sie mit rohen Werten.
return [
    'navigation' => [
        'label' => 'Einstellungen',
        'group' => 'Konfiguration',
        'icon' => 'heroicon-o-cog-6-tooth',
        'sort' => 99,
    ],
    'title' => 'Einstellungen',
    'fields' => [
        'attachment_max_size_kb' => [
            'label' => 'Maximale Größe der Anhänge (KB)',
            'placeholder' => '10240',
            'helper_text' => 'Grenze für jeden aus den Resource-Formularen hochgeladenen Anhang.',
            'tooltip' => '',
            'description' => '',
        ],
        'attachment_mime_types' => [
            'label' => 'Zulässige Dateitypen',
            'placeholder' => 'application/pdf',
            'helper_text' => 'Für Anhänge akzeptierte MIME-Typen (z. B. application/pdf).',
            'tooltip' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'save' => [
            'label' => 'Speichern',
            'icon' => 'heroicon-o-check',
            'tooltip' => 'Speichern',
        ],
        'profile' => [
            'label' => 'Profil',
            'icon' => 'heroicon-o-user-circle',
            'tooltip' => 'Profil',
        ],
        'logout' => [
            'label' => 'Abmelden',
            'icon' => 'heroicon-o-arrow-left-on-rectangle',
            'tooltip' => 'Abmelden',
        ],
    ],
];
