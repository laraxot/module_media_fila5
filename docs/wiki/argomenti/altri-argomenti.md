---
title: "Media · Altri argomenti"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, media, altri-argomenti]
qmd: "Media Altri argomenti"
---

# Media · Altri argomenti

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Competitors 1](#competitors-1-d1f3974196) · `competitors-1.md`
- [Glossario di dominio Media](#glossary-d3ab3df725) · `glossary.md`

<a id="competitors-1-d1f3974196"></a>

## Competitors 1

Fonte `competitors-1.md`

https://github.com/outer-web/filament-image-library


<a id="glossary-d3ab3df725"></a>

## Glossario di dominio Media

Fonte `glossary.md`

Le parole del modulo e dove stanno nel codice. Se glossario e codice divergono, vale il codice. Percorsi relativi a `laravel/Modules/Media/`.

| Termine | Significato | Nel codice |
|---|---|---|
| Media | File della libreria, sul modello Spatie media library. | `app/Models/Media.php` |
| Upload temporaneo | File caricato e non ancora associato in modo definitivo. | `app/Models/TemporaryUpload.php` |
| Conversione | Richiesta di conversione di un media, per esempio video. | `app/Models/MediaConvert.php` |
| Exporter | Oggetto che esegue la conversione; la scelta passa da una sola Action. | `app/Actions/Ffmpeg/GetMediaExporterAction.php` |
| Soluzione errore S3 | Messaggio operativo a partire dal codice errore della diagnostica AWS. | `app/Actions/Diagnostic/Aws/GetAwsS3ErrorSolutionAction.php` |
