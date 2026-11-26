---
title: "Media — File, Immagini, Video e Storage"
type: module-readme
module: Media
status: active
created: 2026-09-14
updated: 2026-11-26
tags: [media, files, images, video, storage]
---

<p align="center">
  <h1 align="center">Media</h1>
  <p align="center"><em>Upload, immagini, video e distribuzione media locale o cloud.</em></p>
</p>

<p align="center">
  <a href="https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white"><img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.2+"></a>
  <a href="https://laravel.com/"><img src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white" alt="Laravel 13"></a>
  <a href="https://filamentphp.com/"><img src="https://img.shields.io/badge/Filament-5-ffab00?logo=laravel&logoColor=white" alt="Filament 5"></a>
  <a href="LICENSE"><img src="https://img.shields.io/badge/License-MIT-green.svg" alt="License MIT"></a>
  <a href="https://github.com/laraxot/module_media_fila5/pulls"><img src="https://img.shields.io/badge/PRs-welcome-brightgreen.svg" alt="PRs welcome"></a>
</p>

<p align="center">
  <img src="https://raw.githubusercontent.com/laraxot/module_media_fila5/dev/docs/screenshots/event-detail-page.png" width="880" alt="Pagina dettaglio con media nel front office">
</p>

Modulo Composer standalone per la gestione dei media nelle applicazioni Laravel
dell'ecosistema Laraxot: upload, storage locale o cloud, elaborazione
immagini e video. Il progetto ospitante decide bucket, CDN, branding e
configurazione.

## Cosa fa

- **Upload e storage** — caricamento sicuro con upload temporanei legati alla
  sessione, validazione MIME/dimensione e supporto multi-disk (locale, S3,
  MinIO).
- **Immagini** — trasformazioni con Intervention Image (resize, crop,
  conversione WebP), thumbnail e gestione dei metadati EXIF.
- **Video** — pipeline FFmpeg (`pbmedia/laravel-ffmpeg`) per transcodifica,
  sottotitoli e estrazione frame per le anteprime.
- **Pannello Filament** — libreria media, operazioni di massa e diagnostica
  dello storage.
- **Azioni accodabili** — logica nelle Action, eseguibili in modo asincrono.

## Documentazione

- [Indice documentazione](docs/index.md) · [Configurazione](docs/configuration.md)
- [FFmpeg](docs/ffmpeg.md) · [Gestione file](docs/file-management.md) · [Performance](docs/performance-optimization.md)
- [Contratti](docs/contracts/) · [ADR](docs/adr/) · [Story](docs/stories/)
- [Changelog](CHANGELOG.md) · [Rilasci](.releaserc.json) (semantic release)

## Sviluppo

- Branch di lavoro: `dev`. I test girano nel contesto dell'app Laravel
  ospitante (`vendor/bin/pest Modules/Media`, `phpstan analyse Modules/Media`).
- Richiede i binari di sistema `ffmpeg` e `gd`/`imagemagick` per le funzioni
  di elaborazione.
- La documentazione resta sotto `docs/` (massimo 100 file `.md`); le decisioni
  vanno in `docs/adr/` e i contratti in `docs/contracts/`.

## Contribuire

Issue e pull request su
[GitHub](https://github.com/laraxot/module_media_fila5). I commit seguono
[Conventional Commits](https://www.conventionalcommits.org/) e citano sempre
l'issue di riferimento (`#N`).
