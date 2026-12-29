<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Caricamenti temporanei',
        'group' => 'Media',
        'icon' => 'heroicon-o-arrow-up-tray',
        'sort' => 96,
    ],
    'label' => 'Caricamento temporaneo',
    'plural_label' => 'Caricamenti temporanei',
    'fields' => [
        'id' => [
            'label' => 'Identificativo',
            'tooltip' => 'Identificativo univoco del record',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Data creazione',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Ultima modifica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'value' => [
            'label' => 'Valore',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea caricamento temporaneo',
        ],
        'edit' => [
            'label' => 'Modifica caricamento temporaneo',
        ],
        'delete' => [
            'label' => 'Elimina caricamento temporaneo',
        ],
        'createAnother' => [
            'label' => 'Crea e aggiungi un altro',
        ],
        'cancel' => [
            'label' => 'Annulla',
        ],
        'applyFilters' => [
            'label' => 'Applica filtri',
        ],
        'resetFilters' => [
            'label' => 'Azzera filtri',
        ],
        'applyTableColumnManager' => [
            'label' => 'Applica colonne',
        ],
        'openColumnManager' => [
            'label' => 'Scegli colonne',
        ],
        'resetColumnManager' => [
            'label' => 'Ripristina colonne',
        ],
    ],
];
