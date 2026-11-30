---
<<<<<<< HEAD
id: module-media-readme
title: "Media - File, Immagini, Video e Documenti"
type: module-readme
category: module-documentation
module: Media
status: active
tags: [media, files, images, video, storage]
created: 2026-09-14
updated: 2026-10-07
qmd: "media files images video ffmpeg storage cdn module documentation"
issues:
  - "https://github.com/laraxot/module_media_fila5/issues/57"
discussions:
  - "https://github.com/laraxot/module_media_fila5/discussions/58"
related:
  - "./docs/"
sources: []
---

# Media

> **File, immagini, video e documenti.**

Upload, storage, trasformazioni e distribuzione media locale o cloud, per l'ecosistema Laraxot.

## Cosa offre

- **Upload**: carico sicuro di file, con upload temporanei legati alla sessione
- **Immagini**: gestione dimensioni e formati (Intervention Image)
- **Video/FFmpeg**: transcodifica e processing
- **S3/CDN**: distribuzione e caching, URL firmati CloudFront
- **Filament admin UI**: libreria media, operazioni di massa, diagnostica S3/AWS

## Perche' questo modulo

- **Gestione file unificata**: API coerente per upload, validazione e storage in tutti i moduli
- **Integrazione FFmpeg**: encoding video con preset di qualita'
- **Cloud-native**: supporto S3/CloudFront con ripiego su storage locale
- **Convenzioni Laraxot**: logica nelle `Actions`, UI admin su XotBase

## Funzionalita' chiave

### Upload e storage
- Upload temporanei con tracciamento di sessione
- Validazione automatica (MIME type, dimensione, estensioni)
- Supporto multi-disk (local, S3, Minio, CloudFront)
- Operazioni di attach atomiche

### Elaborazione immagini
- Trasformazioni Intervention Image (resize, crop, optimize)
- Conversione formato (WebP, fallback AVIF)
- Generazione thumbnail
- Preservazione e sanitizzazione dati EXIF

### Video
- Pipeline di conversione FFmpeg (MP4, WebM, HLS)
- Generazione ed embedding sottotitoli
- Estrazione frame per thumbnail
- Preparazione dello streaming a bitrate adattivo

### Cloud
- Supporto nativo AWS S3, URL firmati CloudFront per contenuti privati
- Compatibilita' Minio per deployment self-hosted
- Invalidazione CDN automatica

> Elenco delle funzionalita' dichiarate nella documentazione storica. Verificato nel codice
> (2026-10-07): WebM, thumbnail, sottotitoli e URL firmati CloudFront. Non trovati in `app/`:
> HLS, AVIF, invalidazione CDN, bitrate adattivo (da verificare prima di promettere queste voci).

## Dipendenze

- `pbmedia/laravel-ffmpeg` e `intervention/image` (vedi `composer.json` per i vincoli correnti)
- `spatie/laravel-medialibrary` (model `Media`, `TemporaryUpload`)
- `spatie/laravel-queueable-action` (Actions asincrone)
- Pacchetti di sistema: `ffmpeg`, `imagemagick` o `gd`

## Confini architetturali

Questo modulo pubblica contratti usabili da altri moduli. La logica vive in `Actions`; la UI admin segue Laraxot/XotBase.

## Integrazione rapida

```bash
cd laravel
php artisan module:list
./vendor/bin/phpstan analyse Modules/Media
```

Per i pattern di integrazione vedi la documentazione locale.

## Documentazione

La mappa tecnica e' in [docs/README.md](./docs/README.md); l'indice completo in [docs/index.md](./docs/index.md).

- [Story BMAD del modulo](./docs/stories/)
- [Architettura](./docs/architecture.md) · [Pattern](./docs/patterns.md) · [Troubleshooting](./docs/troubleshooting.md)
- [FFmpeg](./docs/ffmpeg-usage.md) · [Performance](./docs/performance-optimization.md) · [Migrazioni](./docs/migrations.md) · [Testing](./docs/testing-guidelines.md)
- [Regole del progetto](../../../docs/wiki/)
- [README del progetto](../../README.md)

## Rilascio e automazione

- **Semantic release**: configurazione in [.releaserc.json](./.releaserc.json)
- **Changelog**: [CHANGELOG.md](./CHANGELOG.md)

## Filosofia

- **Scopo prima del codice**: ogni classe serve un caso d'uso specifico.
- **DRY prima dell'orgoglio**: riusare i pattern gia' stabiliti in Laraxot.
- **KISS prima dell'astrazione**: codice semplice e verificabile, non framework astuti.

## Qualita' e manutenzione

Mantenere `declare(strict_types=1);` in PHP, rispettare la configurazione PHPStan del progetto e aggiornare i docs quando i contratti evolvono.

## Scheda tecnica verificata (2026-10-07)

| Voce | Valore |
|---|---|
| Nome dichiarato | `Media` |
| Namespace | `Modules\Media\` |
| File PHP in `app/` | 127 |
| File PHP di test | 46 |
| Aree `app/` rilevate | Actions, Console, Contracts, Conversions, Datas, Enums, Exceptions, Filament, Http, Models, Providers, Rules, Services, Support, View, conversions |
| Migrazioni PHP | 6 |
| SSoT locale | [`docs/`](docs/) e [`docs/bmad/`](docs/bmad/) |

Questa scheda e' un inventario statico, non una dichiarazione di qualita'. Per ogni
modifica eseguire i gate dal progetto Laravel:

```bash
cd laravel
php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/Media
./vendor/bin/pest Modules/Media
```

La responsabilita' del modulo, le decisioni architetturali e le opportunita' sono
documentate negli artefatti BMAD sotto [`docs/bmad/`](docs/bmad/). I numeri vanno
rigenerati quando il modulo cambia; non copiarli in badge non verificati.

---

**Modulo** `media` · **Laraxot ecosystem** · **Project-agnostic**
=======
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
  <a href="https://www.php.net/"><img src="https://img.shields.io/badge/PHP-%5E8.2-777BB4?logo=php&logoColor=white" alt="PHP ^8.2"></a>
  <a href="https://laravel.com/"><img src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white" alt="Laravel 13"></a>
  <a href="https://filamentphp.com/"><img src="https://img.shields.io/badge/Filament-5-ffab00?logo=laravel&logoColor=white" alt="Filament 5"></a>
  <a href="LICENSE"><img src="https://img.shields.io/badge/License-MIT-green.svg" alt="License MIT"></a>
  <a href="https://github.com/laraxot/module_media_fila5/pulls"><img src="https://img.shields.io/badge/PRs-welcome-brightgreen.svg" alt="PRs welcome"></a>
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
- [FFmpeg](docs/ffmpeg.md) · [Gestione file](docs/file-management.md) · [Best practice](docs/best-practices.md)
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
>>>>>>> laraxot/dev
