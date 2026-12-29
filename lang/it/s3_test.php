<?php

declare(strict_types=1);

return [
    'navigation' => [
        'group' => 'Media',
        'label' => 'Prova S3',
    ],
    'fields' => [
        'debug_output' => [
            'description' => 'Output di debug per test S3',
            'label' => 'Esito delle prove',
            'placeholder' => 'Risultati del test verranno mostrati qui',
            'helper_text' => 'Informazioni di debug per la connessione S3',
            'tooltip' => '',
        ],
        'attachment' => [
            'label' => 'Allegato',
            'placeholder' => 'Seleziona file da caricare',
            'helper_text' => 'File da utilizzare per il test di caricamento',
            'description' => 'File di test per verificare il caricamento su S3',
            'tooltip' => '',
        ],
    ],
    'actions' => [
        'sendEmail' => [
            'label' => 'Invia email',
        ],
        'clearResults' => [
            'label' => 'Cancella risultati',
        ],
        'debugConfig' => [
            'label' => 'Mostra configurazione',
        ],
        'testFileOperations' => [
            'label' => 'Prova operazioni sui file',
        ],
        'testCredentials' => [
            'label' => 'Prova credenziali',
        ],
        'testS3Connection' => [
            'label' => 'Prova connessione',
        ],
        'testPermissions' => [
            'label' => 'Prova permessi',
        ],
        'testBucketPolicy' => [
            'label' => 'Prova policy del bucket',
        ],
        'testCloudFront' => [
            'label' => 'Prova CloudFront',
        ],
        'test01' => [
            'label' => 'Prova allegato',
        ],
        'profile' => [
            'label' => 'Profilo',
        ],
        'logout' => [
            'label' => 'Esci',
        ],
    ],
    'label' => 'Prova S3',
    'plural_label' => 'Prove S3',
    'title' => 'Prova S3',
    'sections' => [
        'page' => [
            'title' => 'Disco S3',
            'description' => "Ogni pulsante fa una prova sul disco S3 configurato; l'esito compare nel riquadro.",
        ],
    ],
];
