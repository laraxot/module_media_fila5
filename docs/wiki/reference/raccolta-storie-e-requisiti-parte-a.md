---
title: "Media · Storie e requisiti parte a"
type: reference
qmd: "Media Storie e requisiti parte a indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
created: 2026-12-23
updated: 2026-12-24
---

# Media · Storie e requisiti parte a

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [STORY  Ingressi docs del modulo Media verificati sul codice](#docs-ingressi-media-story-0e1ad33d71) · `stories/docs-ingressi-media.story.md`
- [Riduzione uso di mixed nel modulo Media](#media-mixed-type-reduction-story-1a6e7005e6) · `stories/media-mixed-type-reduction.story.md`
- [Media: foto da fotocamera mobile, scelta galleria e riduzione nel browser](#media-mobile-camera-upload-story-e0937c8aca) · `stories/media-mobile-camera-upload.story.md`
- [Fix swarm PHPStan 2026-09-15: falsi positivi uses()/describe()- group() nei test Pest](#media-phpstan-swarm-pest-uses-group-story-f4cf44c2fd) · `stories/media-phpstan-swarm-pest-uses-group.story.md`
- [Media PHPStan swarm: ground truth stale, sorgenti gia' sane, nessun edit](#media-phpstan-swarm-verifica-fonti-story-24ea00883f) · `stories/media-phpstan-swarm-verifica-fonti.story.md`
- [Chiusura quality-gate modulo Media (phpmd + pest + coverage baseline)](#media-quality-gate-story-a99fdd2cc9) · `stories/media-quality-gate.story.md`
- [Media root .txt hygiene](#media-root-txt-hygiene-story-80691af4d2) · `stories/media-root-txt-hygiene.story.md`
- [Conversione app/Services in QueueableAction nel modulo Media](#media-services-to-actions-story-6803417b89) · `stories/media-services-to-actions.story.md`
- [Media: test mai eseguiti e doppioni per sole maiuscole](#media-test-mai-eseguiti-e-doppioni-maiuscole-story-9b89da373f) · `stories/media-test-mai-eseguiti-e-doppioni-maiuscole.story.md`
- [Media: generatore Webm non registrato e componente Livewire Clip](#media-webm-non-registrato-e-clip-livewire-story-1a0a404b49) · `stories/media-webm-non-registrato-e-clip-livewire.story.md`
- [STORY  Services -  Actions nel modulo Media (residui VideoStream e SubtitleService)](#services-to-actions-media-story-88fcb58dd4) · `stories/services-to-actions-media.story.md`
- [XotBaseResourceTable: dichiarare $model esplicito e verificare colonne reali](#xotbaseresourcetable-model-audit-media-batch-story-397680ba61) · `stories/xotbaseresourcetable-model-audit-media-batch.story.md`
- [BMAD Method v6.3 operativo nel progetto](../../../../Geo/docs/wiki/reference/raccolta-storie-e-requisiti-parte-f.md#bmad-method-58f06866a8) · `wiki/bmad-method.md`

<a id="docs-ingressi-media-story-0e1ad33d71"></a>

## STORY  Ingressi docs del modulo Media verificati sul codice

Fonte `stories/docs-ingressi-media.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] Ingressi docs del modulo Media verificati sul codice"
type: story
status: done
priority: medium
created: 2026-10-14
updated: 2026-10-14
module: Media
tags: [bmad, docs, indice, verifica, docs-organizer, DOC-002, DOC-010]
qmd: "media docs ingressi README 00-INDEX INDEX architecture ARCHITECTURE stale superseded Tenant Services HLS watermark docs-organizer busy"
related:
  - ../README.md
  - ../00-INDEX.md
  - ../../../Fixcity/docs/stories/dcp-56-organizzazione-docs-moduli-e-temi.story.md
  - ../../../../../bmad-output/docs-architecture/module-theme-docs-contract.md
~~~

</details>

# Ingressi docs del modulo Media verificati sul codice

Fase BMAD: documentazione e qualita' (DOC-010 e DOC-002 del piano `bmad-output/stories/docs-organization/`).

## Richiesta

Studiare il modulo Media (codice e `docs/`), correggere gli ingressi (`README.md`, `00-INDEX.md`, `index.md`) solo con fatti verificati, dichiarare directory canoniche, evidence e legacy, collegare solo file esistenti. Vietato spostare, rinominare o cancellare file; vietato `dups --fix`.

## Analisi (cosa fa il modulo, confrontato con cio' che i docs dicevano)

Codice letto: `app/` (124 file PHP), `routes/`, `config/`, `database/migrations`, `lang/`, `tests/`, `composer.json`, `laravel/config/media-library.php`.

Cosa e' vero:

- `Media` estende il modello Spatie MediaLibrary; `TemporaryUpload` implementa `HasMedia`; `MediaConvert` traccia le conversioni; connessione `media` in `Models/BaseModel`. `laravel/config/media-library.php` imposta `media_model` e `temporary_upload_model` sulle classi del modulo.
- 49 Action in `app/Actions` (Video, Subtitle, Stream, S3, CloudFront, Diagnostic/Aws, Diagnostic/S3, Ffmpeg, Image, Storage, TemporaryUpload), un comando `media:convert-video {disk} {file}`, 3 Resource Filament piu' `HasMediaResource`, cluster `Test` con `AwsTest` e `S3Test`.
- Nessuna rotta propria: `routes/web.php` e `routes/api.php` sono vuoti; il pannello `media::admin` espone 19 rotte (`php artisan route:list --name=media`).
- Dipendenze reali dal codice: Xot 85 righe `use`, User 3, UI 2, Job 1. Consumatori (file in `Modules/*/app` e `Themes/*/app`): Blog 9, Notify 8, User 4, Rating 2, Fixcity 2, Cms 2, Xot 1.

Cosa i docs dicevano di falso o non provato:

| Dove | Affermazione | Esito |
|------|--------------|-------|
| `README.md`, `readme.md`, `architecture.md` | dipende da `Tenant` e isola per tenant | nessun riferimento a `Tenant` in `app/`; solo nei `repositories` di `composer.json` |
| `README.md` | wiki legacy in `docs-archive-2026/` | la directory non esiste ne' nel modulo ne' nella radice del repo |
| `INDEX.md` | Services 2 (`SubtitleService`, `VideoStream`) | `app/Services` non esiste; `Actions/Stream` contiene solo `StreamVideoAction` |
| `INDEX.md` | Models 8, Migrations 3, Filament Resources 30, "101+ classi" | Models 4 (+4 Policy), 5 file di migrazione, 41 file in `app/Filament` (3 Resource), 124 file PHP |
| `index.md` | `SubtitleService`, `VideoStream`, `MediaService` come servizi disponibili | nessuno dei tre esiste |
| `index.md`, `architecture.md` | HLS/DASH, watermark automatico, CDN generico | HLS 0 riscontri, DASH 0, watermark 0; esiste solo CloudFront (12 file) |
| `ARCHITECTURE.md` | `UploadMediaAction`, `ProcessMediaAction`, `DeleteMediaAction`, `MediaItem`, `CollectionResource`, consumatori Activity e Lang | classi assenti (0 riscontri in `app/` e `tests/`); consumatori non confermati |
| `index.md` | 55 link a file inesistenti (27 bersagli distinti, ripetuti per concatenazione di due indici) | resi testo "non presente" |
| `00-index.md`, `wiki/00-index.md` | 4 e 10 link rotti, emoji, "Compliant" non provato | copie per variante di maiuscole, marcate `superseded` |
| `docs/lambda_function.py`, `lambda-function.py` | (nessun docs li cita) | identici (`cmp`), esempio AWS Lambda con ffmpeg; nessun uso nel modulo: zero riscontri di "lambda" in `app/`, `config/`, `tests/` |

Struttura dei docs (548 file `.md`): radice 275, `wiki/` 94, `bmad/` 68, `roadmap/` 29, `stories/` 22, `_integration/` 13, `llm-wiki/` 7, `html2pdf/` 7, `raw/` 6, `performance/` 5. Radice per famiglia (regole sul nome del file, non sul contenuto): PHPStan e qualita' 54, altro 46, prodotto 33, conflitti di merge 33, architettura 27, duplicati 20, MCP e AI 19, FFmpeg e video 18, Filament e migrazioni 15, S3 e AWS 10. 45 gruppi di nomi con varianti di maiuscole o separatori (103 file su 217 nomi distinti), 0 file `superseded` prima di questa passata.

## Modifiche

File toccati (tutti con mtime piu' vecchio di 10 minuti al momento della modifica; nessuna riga altrui sovrascritta, sostituzioni di stringhe esatte):

- `docs/README.md`: scopo, linkage, quick start e limiti verificati; rimossa la citazione di `docs-archive-2026/`.
- `docs/00-INDEX.md`: stato verificato, documenti canonici, mappa delle directory (canonica, evidence, legacy), famiglie della radice con conteggi; frontmatter `type: index`, `status: active`.
- `docs/index.md`: tabella "Module Content Overview" corretta, riferimento a `architecture.md`, riga story aggiornata.
- `docs/index.md`: nota di bridge, link inesistenti ridotti a testo, blocco "Servizi disponibili" corretto, intestazione spuria di 9 righe (residuo di merge) rimossa.
- `docs/architecture.md`: correzioni su Tenant, Services, HLS/DASH, watermark, CDN, conteggi; nota sulla sezione copiata da `ARCHITECTURE.md`; frontmatter spurio interno rimosso.
- `docs/ARCHITECTURE.md`: `docs-organizer.py stale --file ARCHITECTURE.md --fix` (status `stale` e nota).
- `docs/00-index.md`, `docs/wiki/00-index.md`, `docs/wiki/00-INDEX.md`, `docs/wiki/index.md`: `status: superseded` con `superseded_by`; contenuto conservato; `wiki/00-INDEX.md` non aveva frontmatter.
- `docs/wiki/index.md`, `docs/wiki/README.md`: inventario reale della wiki (94 file, 13 sottocartelle); il vecchio README descriveva una struttura inesistente.
- `docs/wiki/log.md`, `docs/decision-log.md`: voce datata del 2026-10-14.

Nessun file cancellato, spostato o rinominato.

## Verifica (output reale)

- `docs-organizer.py --busy-minutes 0 links laravel/Modules/Media/docs --by-name` (sola lettura), eventi `unresolved` sui file toccati: prima 69, dopo 0. Per file: `index.md` 55 a 0, `wiki/00-index.md` 10 a 0, `00-index.md` 4 a 0, gli altri gia' 0 (i riferimenti alla presente story sono stati risolti scrivendola). Totale modulo: 769 a 700.
- Baseline errata: alle 07:38 lo stesso comando senza `--busy-minutes 0` dava 3 eventi, perche' i file toccati da meno di 10 minuti (le passate meccaniche delle 07:28) venivano esclusi senza segnalarlo; con `--busy-minutes 0` i file e gli eventi erano 548 e 769.
- `docs-organizer.py --busy-minutes 0 frontmatter` (dry-run): nessun evento sui 14 file toccati dopo la rimozione dei blocchi spuri; YAML letto con `yaml.safe_load` su tutti e 14, chiavi `title`, `type`, `status`, `updated`, `tags`, `qmd` presenti.
- `php artisan list media`: `media:convert-video  Convert Video`. `php artisan route:list --name=media`: `Showing [19] routes`, tutte `media/admin/...`.
- `vendor/bin/phpstan analyse Modules/Media --memory-limit=3G --no-progress --error-format=raw` da `laravel/`: exit 0, nessun errore.
- Pest non eseguito: la suite usa la connessione `media` e non e' stato verificato l'isolamento dal DB di sviluppo con config cache attiva.

## Decisioni

1. `00-INDEX.md` e' l'unico indice operativo; le copie per variante di maiuscole sono `superseded`, non cancellate (nessun indice con nome alternativo).
2. `ARCHITECTURE.md` e' `stale` e non viene riscritto: la fonte e' `README.md` piu' `architecture.md` corretta.
3. I link inesistenti negli ingressi diventano testo "non presente" invece di essere puntati a file "simili": nessun bersaglio inventato. `--annotate` non e' stato usato perche' lavora su tutta la cartella e non su un file.
4. Le righe aggiunte sono in italiano senza emoji; le copie `superseded` conservano il testo originale, emoji compresi.

## Aperto

- 700 eventi `unresolved` restano in 230 file del modulo (primi: `duplicate-methods-analysis.md` 189, `wiki/bottlenecks.md` e `bmad/bottlenecks.md` 17 ciascuno, `bottlenecks.md` 15, `conflitti-merge-risolti*.md` 13): sono copie e cronaca, da trattare con DOC-004.
- Dry-run `frontmatter` con `--busy-minutes 0` dopo le mie correzioni: 67 file senza chiavi richieste (per lo piu' `status`) e 5 blocchi spuri da correggere a mano; l'esclusione silenziosa dei file recenti ha lasciato fuori questi file dalla passata del lead.
- 45 gruppi di nomi con varianti di maiuscole nella radice: servono migration map e revisione umana (DOC-004, DOC-006).
- Contenuto non verificato riga per riga: `ffmpeg-usage.md`, `queueable-actions.md`, `testing.md`, `MIGRATIONS.md`, `phpstan-level10-fixes.md`, `dependency-intelligence.md` (versioni da `composer show` del 2026-03-02) e i documenti di prodotto.
- Codice (fuori perimetro docs): `app/Filament/Clusters/` contiene un file tracciato da 0 byte in una directory dal nome corrotto accanto a `Test/`; due file di create per `medias` e per `temporary_uploads` (la nota `wiki/concepts/temporary-uploads-migration-consolidation.md` dichiara una sola migrazione per modello); `ConvertController` e `resources/views/convert.blade.php` senza rotta; `app/Conversions` e `app/conversions`, `tests/Filament` e `tests/filament` (story 16-4).
- Nessun commit eseguito; il second brain (`bashscripts/ai/wiki/memories/`) e `llm-wiki-qmd.sh update` restano al lead.


<a id="media-mixed-type-reduction-story-1a6e7005e6"></a>

## Riduzione uso di mixed nel modulo Media

Fonte `stories/media-mixed-type-reduction.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "media mixed type reduction.story"
issues: []
discussions: []
id: story-media-mixed-type-reduction
slug: media-mixed-type-reduction
title: "Riduzione uso di mixed nel modulo Media"
description: "Sostituzione best-effort di mixed con tipi concreti dove il tipo reale e' desumibile dal codice, senza toccare i file gia' modificati da un'altra sessione concorrente sullo stesso modulo."
document_type: story
category: bmad
scope: module:Media
status: done
priority: low
created_at: '2026-09-04'
updated_at: '2026-09-04'
tags: [bmad, story, phpstan, mixed, type-safety, media]
~~~

</details>

Testo uguale o quasi a [Riduzione uso di mixed nel modulo Media](../argomenti/storie-concluse.md#0042-media-mixed-type-reduction-8bb3eca47f). Originale: `git show f6c6bfbc93:laravel/Modules/Media/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**Riduzione uso di mixed nel modulo Media**


<a id="media-mobile-camera-upload-story-e0937c8aca"></a>

## Media: foto da fotocamera mobile, scelta galleria e riduzione nel browser

Fonte `stories/media-mobile-camera-upload.story.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Media: foto da fotocamera mobile, scelta galleria e riduzione nel browser"
type: story
status: review
priority: P1
module: Media
created: 2026-10-27
updated: 2026-10-27
tags: [bmad, story, media, upload, fotocamera, mobile, capture, filepond, heic, livewire]
qmd: "upload fotocamera mobile capture environment galleria filepond imageResizeTargetWidth heic riduzione foto 2 MB"
related:
  - ../../../Fixcity/docs/stories/dcp-378-foto-da-fotocamera-oltre-il-limite-di-upload.story.md
  - ../../../Fixcity/resources/views/filament/forms/components/dc-file-upload.blade.php
  - ../../../../Themes/Sixteen/resources/js/components/camera-upload.js
~~~

</details>

Testo uguale o quasi a [Media: foto da fotocamera mobile, scelta galleria e riduzione nel browser](../argomenti/storie-aperte.md#0024-media-mobile-camera-upload-839c1678a1). Originale: `git show f6c6bfbc93:laravel/Modules/Media/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**Media: foto da fotocamera mobile, scelta galleria e riduzione nel browser**


**Verifica**

- Build del tema (`npm run build && npm run copy`): `window.MediaCameraImage` in `app-*.js`; `heic2any` solo in `vendor-image-conversion-*.js`,


<a id="media-phpstan-swarm-pest-uses-group-story-f4cf44c2fd"></a>

## Fix swarm PHPStan 2026-09-15: falsi positivi uses()/describe()- group() nei test Pest

Fonte `stories/media-phpstan-swarm-pest-uses-group.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "media phpstan swarm 2026 09 15 pest uses group.story"
issues: []
discussions: []
id: story-media-phpstan-swarm-2026-09-15-pest-uses-group
slug: media-phpstan-swarm-2026-09-15-pest-uses-group
title: "Fix swarm PHPStan 2026-09-15: falsi positivi uses()/describe()->group() nei test Pest"
document_type: story
category: bmad
scope: module:Media
status: done
priority: medium
created_at: '2026-09-15'
updated_at: '2026-09-15'
tags: [bmad, story, phpstan, pest, media, phpstan-swarm]
related:
  - ./media-quality-gate.story.md
~~~

</details>

Testo uguale o quasi a [Fix swarm PHPStan 2026-09-15: falsi positivi uses()/describe()->group() nei test Pest](../argomenti/storie-concluse.md#0043-media-phpstan-swarm-15-pest-uses-group-a012fc36d2). Originale: `git show f6c6bfbc93:laravel/Modules/Media/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**Fix swarm PHPStan 2026-09-15: falsi positivi uses()/describe()->group() nei test Pest**


<a id="media-phpstan-swarm-verifica-fonti-story-24ea00883f"></a>

## Media PHPStan swarm: ground truth stale, sorgenti gia' sane, nessun edit

Fonte `stories/media-phpstan-swarm-verifica-fonti.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
type: story
id: media-phpstan-swarm-verifica-fonti
slug: media-phpstan-swarm-verifica-fonti
title: "Media PHPStan swarm: ground truth stale, sorgenti gia' sane, nessun edit"
description: "Verifica scope-prima-errore sui file Media del brief swarm: il FATAL Media.php:458 e gli internal error non sono riproducibili, il codice usa gia' Safe/generics. Nessuna modifica al codice."
document_type: story
category: bmad
scope: module:Media
status: ready-for-dev
priority: high
created: 2026-10-15
updated: 2026-10-15
tags: [bmad, story, phpstan, quality-gate, media, swarm, second-brain]
related:
  - ./01.Media-phpstan-fix.story.md
  - ./media-quality-gate.story.md
  - ./media-mixed-type-reduction.story.md
~~~

</details>

# Media PHPStan swarm: verifica fonti, nessun edit necessario

## Fase BMAD: Analysis (Quick Flow, fix/probe)

## Richiesta

Brief swarm PHPStan, scope `laravel/Modules/Media/`: FATAL `Media.php:458`
Unterminated comment + internal error ambiente su `UploadFileAction`
(`is_readable`), `SaveAttachmentsAction` (`basename`), `MediaFactory`
(`random_int`), `TemporaryUpload` (`is_a`), `FileExtensionRule`
(`mb_strtolower`), `SubtitleService` (`SimpleXMLElement`); cercare altri
errori Media; story BMAD; no QMD; vincoli neon/baseline/ignore e git
intoccabili, forward-only.

## Scopo ricostruito per file (prima dell'errore)

| File | Scopo | Stato rilevato 2026-10-15 |
|---|---|---|
| `app/Models/Media.php` | Modello Spatie esteso: query per sessione, relazioni creator/temporaryUpload/mediaConverts, helper URL conversioni | Sano: ~240 righe, chiude con `}`. Riga 458 non esiste. Nessun commento unterminated, docblock property/method integri |
| `app/Actions/S3/UploadFileAction.php` | Upload file locale su S3 via ObjectUploader con logging | Sano: `Safe\fopen/fclose/filesize/mime_content_type`; `file_exists`/`is_readable` nativi (Safe non li wrappa, corretto non wrappare) |
| `app/Actions/SaveAttachmentsAction.php` | Salva allegati in media library via file temporaneo | Sano: `Safe\file_put_contents/tempnam/unlink`; `basename`/`file_exists` nativi (corretto) |
| `database/factories/MediaFactory.php` | Factory stati default/image/document + mime map | Sano: `@extends Factory<Media>`, `random_int` nativo (lancia ValueError nativo, nessun wrapper Safe richiesto) |
| `app/Models/TemporaryUpload.php` | Upload temporanei con session affinity, conversioni preview, move | Sano: nessun `is_a`; `\is_string` nativo in `getDiskName` (corretto) |
| `app/Rules/FileExtensionRule.php` | ValidationRule estensioni ammesse | Sano: `mb_strtolower` nativo (Safe non lo wrappa); closure tipizzata `lowercase-string` |
| `SubtitleService` | Non esiste nel modulo | Superato da `Actions/Subtitle/ParseSubtitleXmlAction.php` + `ExtractSubtitlePlainTextAction.php`, entrambi con `Safe\simplexml_load_string/realpath` e throw tipizzate |
| `app/Models/MediaConvert.php`, `BaseModel.php`, factories restanti, `AttachMediaAction`, `GenerateTemporaryUploadPathAction`, `GetAttachmentsSchemaAction`, subtitle actions restanti | Supporto conversioni/casts, path temporanei, schema allegati | Letti interi: sintassi sana, generics presenti (`BelongsTo<Media, $this>`, `list<string>`, `array<string, mixed>`) |

## Causa radice: ground truth stale, non codice rotto

1. `phpstan_modules_initial.json` e `phpstan_output.txt` **non esistono** nel
   repo (verificato listing root, `.tmp/`, `bmad-output/`). Il brief descrive
   uno stato superato: swarm/story precedenti (v. `01.Media-phpstan-fix`,
   `media-quality-gate`, `media-mixed-type-reduction`) hanno gia' portato
   Media a zero errori con esattamente le tipizzazioni richieste
   (`Safe\`, string, generics).
2. Gli "internal error ambiente" citati sono per natura **ambiente**
   (symbol discovery Larastan), non correggibili nel codice senza workaround
   vietati: correttamente **segnalati, non aggirati**.
3. Report esistenti a root confermano: `media_report.json` (internal error su
   `tests/Unit/Models/MediaTest.php`) e `media_report_2.json`
   (`function.notFound` Pest nella stessa fixture) riguardano solo `tests/`,
   che `phpstan.neon` **esclude dal gate** (`excludePaths:
   laravel/Modules/*/tests`). Fuori gate, nessuna azione.

## Modifiche

Nessuna. `phpstan.neon`, baseline, ignore, git: intoccati. Principio
ponytail: il diff piu' corto che risolve un problema gia' risolto e' nessun
diff.

## Verifica

- Lettura integrale dei file in tabella (scope-prima-errore); nessun marker
  `<<<<<<<`, nessun commento unterminated, docblock preservati.
- Gate canonico (`./vendor/bin/phpstan analyse Modules/Media`, `php -l`,
  Pest mirato) **non eseguibile in questa sessione**: tool bash legato a
  sandbox Daytona senza `DAYTONA_API_KEY`, quindi niente esecuzione. La
  verifica resta statica e va ripetuta dal coordinatore con env funzionante.
- Lock/unlock file: non applicabili (nessun edit, nessun comando eseguibile);
  nessun conflitto di ownership.
- QMD/second-brain update: omesso su istruzione del brief ("No QMD"); spetta
  al coordinatore a swarm fermo.

## Decisioni

- D1: nessun edit su codice sano: rifare tipizzazioni esistenti sarebbe churn.
- D2: internal error ambiente si segnalano, mai si workaroundano (coerente con
  divieto baseline/ignore).
- D3: report `media_report*.json` su `tests/` esclusi dal gate: nessuna azione.

## Aperto

- TODO(coordinatore): run canonico `cd laravel && ./vendor/bin/phpstan analyse
  Modules` con exit code + conteggi json a swarm fermo; questa verifica Media
  e' statica in attesa di env con shell.
- Claim: perimetro `laravel/Modules/Media/` verificato senza modifiche; file
  condivisi/base (Xot, vendor) non toccati.


<a id="media-quality-gate-story-a99fdd2cc9"></a>

## Chiusura quality-gate modulo Media (phpmd + pest + coverage baseline)

Fonte `stories/media-quality-gate.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "media quality gate 2026 09 04.story"
issues: []
discussions: []
id: story-media-quality-gate-2026-09-04
slug: media-quality-gate-2026-09-04
title: "Chiusura quality-gate modulo Media (phpmd + pest + coverage baseline)"
description: "Verifica baseline PHPStan (0 errori confermato), fix mirati PHPMD (5 finding reali risolti su 163), tentativo Pest sotto ambiente concorrente pesante con root-cause di un bootstrap crash intermittente in Modules/Xot non correlato al modulo."
document_type: story
category: bmad
scope: module:Media
status: done
priority: medium
created_at: '2026-09-04'
updated_at: '2026-09-04'
tags: [bmad, story, quality-gate, phpmd, phpstan, pest, media]
related:
  - ./media-services-to-actions.story.md
  - ./media-mixed-type-reduction.story.md
  - ../coverage.md
  - ../../../../docs/chat/xot-blade-component-bootstrap-crash-wip.md
~~~

</details>

Testo uguale o quasi a [Chiusura quality-gate modulo Media (phpmd + pest + coverage baseline)](../argomenti/storie-concluse.md#0045-media-quality-gate-d00dcbfcce). Originale: `git show f6c6bfbc93:laravel/Modules/Media/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**Chiusura quality-gate modulo Media (phpmd + pest + coverage baseline)**


<a id="media-root-txt-hygiene-story-80691af4d2"></a>

## Media root .txt hygiene

Fonte `stories/media-root-txt-hygiene.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "media root txt hygiene.story"
issues: []
discussions: []
title: "Media root .txt hygiene"
module: "Media"
type: story
status: done
tags: [root, hygiene, txt, docs]
created: 2026-09-07
updated: 2026-09-07
~~~

</details>

Testo uguale o quasi a [Story: Media root .txt hygiene](../argomenti/storie-concluse.md#0026-media-root-txt-hygiene-a41a0f9fe7). Originale: `git show f6c6bfbc93:laravel/Modules/Media/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**Story: Media root .txt hygiene**


<a id="media-services-to-actions-story-6803417b89"></a>

## Conversione app/Services in QueueableAction nel modulo Media

Fonte `stories/media-services-to-actions.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "media services to actions.story"
issues: []
discussions: []
id: story-media-services-to-actions
slug: media-services-to-actions
title: "Conversione app/Services in QueueableAction nel modulo Media"
description: "Retiro delle classi sotto app/Services/: la migrazione a QueueableAction era gia' stata eseguita da una sessione precedente, restava solo un residuo duplicato non convertito e i test che referenziavano ancora le classi Service."
document_type: story
category: bmad
scope: module:Media
status: done
priority: medium
created_at: '2026-09-04'
updated_at: '2026-09-04'
tags: [bmad, story, queueable-action, no-services-rule, media]
related:
  - ../../../../bashscripts/ai/wiki/rules/no-services-rule.md
  - ../../../Tenant/docs/concepts/tenant-service-to-actions-migration.md
~~~

</details>

Testo uguale o quasi a [Conversione app/Services in QueueableAction nel modulo Media](../argomenti/storie-concluse.md#0048-media-services-to-actions-48020c5a42). Originale: `git show f6c6bfbc93:laravel/Modules/Media/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**Conversione app/Services in QueueableAction nel modulo Media**


<a id="media-test-mai-eseguiti-e-doppioni-maiuscole-story-9b89da373f"></a>

## Media: test mai eseguiti e doppioni per sole maiuscole

Fonte `stories/media-test-mai-eseguiti-e-doppioni-maiuscole.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Media: test mai eseguiti e doppioni per sole maiuscole"
type: story
status: ready-for-dev
priority: P2
created: 2026-10-20
updated: 2026-10-20
module: Media
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on: ["decisione dell'utente su quale variante tenere e su quale lato allineare i 3 test rossi", "guardia DB dentro", "verdetto Pest P0 dell'utente"]
related: [./16-4-media-case-variant-consolidation.md, ./16-2-case-variant-dirs-guard.md, ./phpstan-test-wave-media.story.md, ./services-to-actions-media.story.md, ./media-quality-gate.story.md, ./media-webm-non-registrato-e-clip-livewire.story.md, ../case-sensitivity-rules.md, ../../../Xot/docs/stories/test-database-guard.story.md]
tags: [bmad, media, pest, phpunit, suffix, case-sensitivity, tests]
~~~

</details>

# Media: test mai eseguiti e doppioni per sole maiuscole

Fase BMAD: Analisi (nessun test eseguito, nessun file di test toccato).

## Richiesta

Come maintainer del modulo Media voglio che ogni file di test scritto venga davvero raccolto da Pest e che esista una sola copia per nome, cosi' che "verde" voglia dire che i test girano.
Il perche': `laravel/phpunit.xml:11-12` raccoglie solo i file che finiscono per `Test.php` (con la T maiuscola), quindi un test salvato in minuscolo non gira mai e nessuno se ne accorge; in piu' la stessa coppia esiste in due cartelle che differiscono per le maiuscole. Il tema dei doppioni e' gia' in [16-4](raccolta-storie-e-requisiti.md#16-4-media-case-variant-consolidation-0a66e30fc8) e in [phpstan-test-wave-media](./phpstan-test-wave-media.story.md) ("Aperto" punto 3); qui c'e' il delta: il difetto del suffisso, il confronto dei quattro file e il triage dei 3 test rossi.

## Scopo

`MediaConvertResourceTest` verifica che il form di conversione (`MediaConvertForm`) esponga un `Radio` e un `TextInput`: serve a non rompere in silenzio la scelta del formato di conversione. `MediaHighestMissCoverageTest` e' uno sweep di copertura sulle classi Filament e sui comandi del modulo.

## Stato misurato

Misure del 2026-10-20 13:54 UTC, da `laravel/`.
- Suffisso: `sed -n 11,12p phpunit.xml` stampa `<directory suffix="Test.php">tests</directory>` e `<directory suffix="Test.php">Modules/*/tests</directory>`; il suffisso e' confrontato in modo sensibile alle maiuscole.
- Media: `/usr/bin/find Modules/Media/tests -type f -name '*.php' | wc -l` stampa `48`; con `-name '*Test.php'` stampa `40`; i 6 di supporto sono stub, fixture, `TestCase.php`, `Pest.php`; i 2 non raccolti sono `tests/Filament/Resources/mediaconvertresourcetest.php` e `tests/filament/resources/mediaconvertresourcetest.php`. Controprova: `/usr/bin/find Modules/Media/tests -type f -iname '*test.php' | wc -l` stampa `42` (40 + 2): il filtro vede i nomi in minuscolo.
- Stesso difetto fuori da Media, due metodi concordi: `git ls-files -- 'Modules/*/tests/*' | grep -iP 'test\.php$' | grep -vP 'Test\.php$' | wc -l` e `/usr/bin/find Modules/*/tests -type f -iname '*test.php' ! -name '*Test.php'` danno `17`: Cms 10, Media 2, Notify 2, Gdpr 1, Geo 1, Xot 1. Non sono di Media: vanno segnalati ai rispettivi moduli.
- Doppioni: `git -C Modules/Media ls-files tests | awk '{print tolower($0)}' | sort | uniq -d` stampa 1 chiave, che raccoglie 4 file (l'altra sessione parla di "4": sono 4 file di un solo gruppo, non 4 coppie). Le directory `tests/Feature` e `tests/feature` della 16-4 sono gia' risolte (`ls Modules/Media/tests` mostra solo `Filament` e `filament` come coppia).
- Fuori da `tests/` restano altre 2 coppie per maiuscole in `app/conversions` (`PowerPoint`, `Webm`): le tratta [media-webm-non-registrato-e-clip-livewire](#media-webm-non-registrato-e-clip-livewire-story-1a0a404b49).
- I 4 file hanno lo stesso namespace `Modules\Media\Tests\Filament\Resources` e lo stesso test "get form schema returns expected components". Differenze lette con `diff`: `Filament/Resources/MediaConvertResourceTest.php` (23 righe) chiama `(new MediaConvertForm)->getFormSchema()` e usa `Modules\Media\Tests\TestCase`; `filament/resources/MediaConvertResourceTest.php` e `filament/resources/mediaconvertresourcetest.php` sono identici fra loro (stesso md5) e chiamano `app(MediaConvertResource::class)->getFormSchema()`; `Filament/Resources/mediaconvertresourcetest.php` fa lo stesso ma con `Tests\TestCase` (la base dell'app, non del modulo). Solo 2 dei 4 vengono raccolti (quelli in `Test.php`).
- Storia: i tre doppioni sono comparsi con il commit `4d58d665` del 2026-10-08 (`git -C Modules/Media log --name-status -- tests/Filament tests/filament`); [case-sensitivity-rules](raccolta-funzionalita.md#case-sensitivity-rules-c94f3d8346) dice che la variante minuscola era stata rimossa: non e' vero.
- 3 test rossi (riportati da [phpstan-test-wave-media](./phpstan-test-wave-media.story.md) e [services-to-actions-media](#services-to-actions-media-story-88fcb58dd4), non rieseguiti oggi). Cause lette nel codice: `tests/Unit/MediaHighestMissCoverageTest.php:66` pretende la chiave `file` in `MediaForm::getFormSchema()`, che restituisce `name`, `file_name`, `mime_type`, `disk`, `size`, `collection_name` (`MediaResource/Schemas/MediaForm.php:18-25`); `:78` chiama `ListMedia::getTableColumns()`, che e' `final` in `Xot/app/Filament/Resources/Pages/XotBaseListRecords.php:85` e restituisce `[]` (le colonne vivono in `Tables/MediaTable.php:28`, dove `file_name` c'e'); `:140` riflette `ViewMedia::getInfolistSchema()`, che nella pagina non esiste (`grep -n getInfolistSchema Media/app/Filament/Resources/MediaResource/Pages/*.php` e `Xot/app/Filament/Resources/Pages/*.php`: 0 righe; il metodo e' in `Schemas/MediaInfolist.php:16`) e `media_grid` non e' tra le sue chiavi. Quindi i test 2 e 3 cercano il dato nella pagina invece che nella classe Table/Schema.

## Lavoro

1. Scegliere la copia da tenere leggendo i file, non per data (regola della 16-4). Raccomandata: `tests/Filament/Resources/MediaConvertResourceTest.php`: chiama lo schema direttamente e usa la `TestCase` del modulo.
2. Portare nel file tenuto il caso che solo le altre copie coprono: un secondo `test()` che passa dal `MediaConvertResource` e controlla le stesse chiavi (cosi' si verifica anche la delega). Poi rimuovere con `git rm` i tre doppioni (`Filament/Resources/mediaconvertresourcetest.php`, `filament/resources/*`) e la cartella `tests/filament`. Non rinominare la variante minuscola in `...Test.php`: creerebbe un terzo doppione.
3. Rendere il difetto non ripetibile: una guardia (test di architettura o Pest) che fallisca se un file sotto `tests/` finisce per `test.php` senza la T maiuscola. Per Media in questa story; per gli altri 15 file serve una riga ai moduli e, per la guardia globale, a Xot.
4. I 3 test rossi, solo dopo la ripresa di Pest: allineare il test al prodotto (usare `MediaTable`, `MediaInfolist`, le chiavi reali di `MediaForm`), salvo decisione diversa sul prodotto.
Rischio: alla ripresa di Pest i 2 test oggi invisibili possono rivelarsi rossi; sono comunque codice mai provato.

## Acceptance criteria

- [ ] `git -C Modules/Media ls-files tests | awk '{print tolower($0)}' | sort | uniq -d | wc -l` stampa `0` (oggi `1`).
- [ ] `/usr/bin/find Modules/Media/tests -type f -name '*.php' -iname '*test.php' ! -name '*Test.php' | wc -l` stampa `0` (oggi `2`); controprova: stesso comando senza `! -name` stampa il numero dei test.
- [ ] `ls Modules/Media/tests/filament` fallisce con "No such file".
- [ ] `grep -c "^test(" Modules/Media/tests/Filament/Resources/MediaConvertResourceTest.php` stampa almeno `2`.
- [ ] Esiste la guardia sul suffisso e fallisce se si aggiunge un file `tests/x/fooboartest.php` di prova (poi rimosso).
- [ ] I 3 test di `MediaHighestMissCoverageTest.php` passano o sono rimossi con motivazione scritta; PHPStan gated su `Modules/Media/tests`: exit 0.

## Verifica

- I comandi degli AC. Dopo la guardia DB e il verdetto Pest: `cd laravel && XDEBUG_MODE=off ./vendor/bin/pest --no-coverage Modules/Media/tests/Filament/Resources/MediaConvertResourceTest.php Modules/Media/tests/Unit/MediaHighestMissCoverageTest.php`, con output atteso "passed" e nessun "skipped" per DB.
- Controprova del `0` sul suffisso: creare un file di prova `Modules/Media/tests/Unit/zztest.php` in una copia temporanea (non nel repo) e vedere che il comando lo conta; oppure applicare lo stesso `find` a `Modules/Cms/tests`, che deve stampare 10.
- `php -l` sui test toccati e PHPStan col gate dei Vincoli.

## Vincoli

- PHPStan: unica config `laravel/phpstan.neon`, la modifica solo l'utente; mai altri `.neon`, mai `-c`/`--level`, nessun baseline/ignore. Ogni invocazione passa dal gate condiviso: `cd laravel && flock -w 1500 /tmp/claude-1000/-mnt-nas07-var-www--bases-base-quaeris-fila5/aeabb365-8395-48f4-b7d4-9fbb17ad85d3/scratchpad/phpstan-gate.lock nice -n 10 ./vendor/bin/phpstan analyse <path...> --memory-limit=2G --no-progress --error-format=raw` (max ~8 file o un modulo; `analyse Modules` intero solo dopo il "run completo finito" dell'altra sessione).
- Pest e PHPUnit FERMI: il 2026-10-20 `RefreshDatabase` ha fatto `migrate:fresh` su `quaeris_data_test`. Si riprende solo quando la guardia DB e' dentro (story `laravel/Modules/Xot/docs/stories/test-database-guard.story.md`) e l'utente ha confermato che i DB `*_test` sono usa-e-getta. Fino ad allora la verifica e' PHPStan + `php -l` + lettura.
- Concorrenza: altre sessioni scrivono nello stesso repo. Prima di scrivere un file esistente: `bashscripts/lock/check.sh <f> && [ $(( $(date +%s) - $(stat -c %Y <f>) )) -gt 120 ] && bashscripts/lock/lock.sh <f>`; un solo agente PHP per modulo; niente commit, reset, checkout, stash.
- zsh non divide `$VAR` in argomenti: usa array (`A=(x y); cmd $A`) o `xargs -a`. Un pattern `rg` che inizia con `-` richiede `-e`. Un `0` va sempre controprovato (rg -P piu' un secondo metodo).
- Docs: artefatti BMAD solo in `laravel/Modules/<M>/docs/`; nomi senza date; nessun Service (`app/Services` vietata, logica in Spatie QueueableAction con `execute()`); Filament: solo basi `XotBase*`, logica nelle Actions, nessuna stringa UI hardcoded (chiavi in `lang/`).
- Specifici: niente `RefreshDatabase`/`migrate:fresh` nei test; non toccare `laravel/phpunit.xml` per cambiare il suffisso (cambierebbe cosa si esegue in tutto il repo); non cancellare i file di test senza decisione scritta dell'utente.

## Decisioni aperte

1. Quale copia tenere e se cancellare le altre tre. Raccomando di si: sono varianti di un test da 22 righe.
2. Per i 3 test rossi, allineare il test al prodotto (raccomando) o il prodotto al test (aggiungere `file` a `MediaForm`, `media_grid` all'infolist).
3. Una guardia globale sul suffisso, che toccherebbe i 15 file di altri moduli: serve il consenso di Xot e dei moduli.

## Come ripartire

1. `cd /mnt/nas07/var/www/_bases/base_quaeris_fila5/laravel && git -C Modules/Media ls-files tests | awk '{print tolower($0)}' | sort | uniq -d` e `/usr/bin/find Modules/Media/tests -type f -iname '*test.php' ! -name '*Test.php'`, per rimisurare.
2. Leggere i 4 file con `diff` (comandi nello Stato misurato), chiedere all'utente le decisioni 1 e 2.
3. Eseguire il Lavoro 1-3 con il lock, poi gli AC con i comandi indicati; il punto 4 solo quando Pest riprende.


<a id="media-webm-non-registrato-e-clip-livewire-story-1a0a404b49"></a>

## Media: generatore Webm non registrato e componente Livewire Clip

Fonte `stories/media-webm-non-registrato-e-clip-livewire.story.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Media: generatore Webm non registrato e componente Livewire Clip"
type: story
status: ready-for-dev
priority: P2
created: 2026-10-20
updated: 2026-10-20
module: Media
epic: ../../../Xot/docs/bmad/epic-code-quality-ratchet.md
depends_on: ["decisione dell'utente: cancellare Webm o completarlo", "decisione dell'utente sulla variante di maiuscole di app/conversions"]
related: [./debug-calls-removal-media.story.md, ./16-4-media-case-variant-consolidation.md, ./12.1.media-clip-not-widget.story.md, ./media-test-mai-eseguiti-e-doppioni-maiuscole.story.md, ../bmad/livewire-inventory.md, ../../../Xot/docs/bmad/livewire-to-filament-widgets-inventory.md, ../../../Xot/docs/bmad/stories/livewire-to-filament-widgets-fleet.story.md]
tags: [bmad, media, media-library, image-generator, ffmpeg, livewire, retire]
~~~

</details>

# Media: generatore Webm non registrato e componente Livewire Clip

Fase BMAD: Analisi e decisione (nessun PHP toccato; `Webm.php` ha una modifica non committata della story [debug-calls-removal-media](raccolta-storie-e-requisiti.md#debug-calls-removal-media-story-335851bf21)).

## Richiesta

Come maintainer del modulo Media voglio che nel modulo non resti codice che dichiara una capacita' che non ha (un generatore video che lancia sempre) ne' un componente Livewire senza vista ne' chiamanti, cosi' che il codice dica quello che fa e la regola "niente Livewire custom" sia vera anche per Media.
Il perche': `Webm::convert()` e' stato svuotato il 2026-10-20 e lancia `LogicException`; `Clip` e' un componente che la story 12.1 dava per cancellato il 2026-09-21 ed e' invece tracciato.

## Scopo

- `Conversions/VideoGenerators/Webm.php` voleva essere un `ImageGenerator` di Spatie media-library: dato un video, produrre l'immagine di anteprima, per chi carica video nelle collezioni media. E' nato da un generatore webp-to-png ed e' rimasto a meta'.
- `Http/Livewire/Card/Video/Clip.php` (86 righe) mostrava un clip e apriva un modale per cambiare `title` e `subtitle` di un modello qualsiasi (`public Model $model`), per chi cura i contenuti video lato front.

## Stato misurato

Misure del 2026-10-20 13:57 UTC, da `laravel/`.
- Non registrato: `grep -n "Webm\|VideoGenerators\|PowerPoint" config/media-library.php | wc -l` stampa `0`; controprova: `grep -n "Video::class" config/media-library.php` stampa la riga 193 (`image_generators`, righe 187-194: Image, Webp, Avif, Pdf, Svg, Video). Il solo file di config e' `laravel/config/media-library.php` (`/usr/bin/find . -name media-library.php -not -path './vendor/*'`).
- Chiamanti: `git grep -nw Webm -- Modules ':!*.md' ':!coverage.xml'` e `rg -n -P "\bWebm\b" Modules --glob '*.php' --glob '!**/docs/**'` danno entrambi `7` righe: 2 definizioni (`app/Conversions/VideoGenerators/Webm.php:11,16` e la copia minuscola `app/conversions/videogenerators/Webm.php:11`) e 4 nel test `tests/Unit/Conversions/GeneratorsAndAttachmentDataTest.php:9,19,26,41`. Nessun chiamante di produzione.
- Ridondanza: lo `ImageGenerator` incluso in Spatie (`vendor/spatie/laravel-medialibrary/src/Conversions/ImageGenerators/Video.php:54-61`) gestisce `webm, mov, mp4, m4v` e i mime corrispondenti; `Webm` dichiara solo `mp4`, `video/mpeg`, `video/mp4` (`Webm.php:40` e `:52`) e `requirementsAreInstalled()` torna sempre `true` senza controllare ffmpeg. La factory sceglie il primo generatore in ordine di config che sa trattare il file (`ImageGeneratorFactory::forMedia`): registrato prima di `Video`, `Webm` intercetterebbe ogni mp4 e lancerebbe.
- ffmpeg: la libreria PHP c'e' (`vendor/php-ffmpeg/php-ffmpeg/src/FFMpeg/FFMpeg.php`), il binario no su questo host (`test -x /usr/bin/ffmpeg` fallisce; `config/media-library.php:213` `FFMPEG_PATH` default `/usr/bin/ffmpeg`): non so se in produzione c'e'.
- La trascodifica vera (non l'anteprima) sta altrove: `app/Actions/Video/ConvertVideoByMediaConvertAction.php` e `app/Console/Commands/ConvertVideoCommand.php`. Un `ImageGenerator` non trascodifica: il nome "Webm" e' fuorviante.
- Coppie per maiuscole in `app/`: `git -C Modules/Media ls-files app | awk '{print tolower($0)}' | sort | uniq -d` stampa 2 chiavi (`PowerPoint`, `Webm`), cioe' 4 file, tutti presenti su disco (`/usr/bin/find Modules/Media/app -ipath '*conversions*' -type f | wc -l` stampa `4`). La story [debug-calls-removal-media](raccolta-storie-e-requisiti.md#debug-calls-removal-media-story-335851bf21) scriveva che il minuscolo era solo una cartella vuota: oggi non e' vero. La copia minuscola di `Webm` ha ancora il corpo vecchio (restituisce un percorso `.webmXXX` inesistente); quella di `PowerPoint` differisce dalla maiuscola solo per la posizione di `declare(strict_types=1)`. Anche `PowerPoint` non e' in `image_generators`.
- Clip: `/usr/bin/find Modules/Media \( -path '*/Http/Livewire*' -o -path '*/app/Livewire*' \) ! -path './vendor/*'` stampa `app/Http/Livewire`, `.gitkeep`, `_components.json` (`[]`) e `Card/Video/Clip.php`. `git -C Modules/Media log -n1 --format='%h %ad' --date=short -- app/Http/Livewire/Card/Video/Clip.php` stampa `f30fc50e 2026-10-15`: il file e' vivo e modificato dopo il "cancellato" della 12.1.
- Chiamanti di Clip: 0 con due metodi. `git grep -nE "Card\\\\Video\\\\Clip|card\.video\.clip|livewire:card" -- Modules Themes app resources routes config ':!*.md'` e `rg -n -P "Card\\\\+Video\\\\+Clip|card\.video\.clip|<livewire:card\.|@livewire\(\s*['\"]card\."` non stampano nulla; controprova: `git grep -nE "<livewire:" -- Modules Themes ':!*.md' | wc -l` stampa `22`.
- Senza vista e senza ascoltatori: `render()` chiede `GetViewAction::execute('edit')` ma `/usr/bin/find Modules/Media/resources/views -ipath '*clip*' -o -ipath '*livewire*'` non stampa nulla; l'evento `showModal` emesso da `editClip()` (`Clip.php:61`) non ha ascoltatori Livewire in `Modules`, `Themes`, `resources`.
- Il piano Livewire dell'altra sessione lo classifica `RETIRE`, gemello "nessuno": [fleet](../../../../Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#livewire-to-filament-widgets-fleet-story-777239ec79) tabella per classe, e [inventory](../../../../Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#livewire-to-filament-widgets-inventory-89565a841d). `Xot/tests/Unit/NoLivewireDirectoriesInModulesTest.php` (glob `Modules/*/app/Http/Livewire`) e' quindi rosso per Media per lettura (non eseguito).

## Lavoro

1. `Webm`, decisione (utente). Raccomandata A, cancellare: `app/Conversions/VideoGenerators/Webm.php`, la copia minuscola, le due `test()` su Webm in `GeneratorsAndAttachmentDataTest.php` (righe 25-48; il file ha modifiche non committate, usare il lock) e il riferimento nel commento di testa (riga 19). Il lavoro che voleva fare lo fa gia' `Video` di Spatie. Alternativa B, completare: servirebbe ffmpeg verificato, `requirementsAreInstalled()` reale, registrazione dopo `Video` in `image_generators` e test con un file vero; costo alto per un risultato che Spatie gia' offre.
2. Copie minuscole di `app/conversions/**` (`Webm`, `PowerPoint`): secondo la [16-4](raccolta-storie-e-requisiti.md#16-4-media-case-variant-consolidation-0a66e30fc8) si leggono entrambe le copie e si tiene la PascalCase. Qui: `git rm` delle due minuscole dopo conferma. Se `PowerPoint` resta, decidere se registrarlo o cancellarlo (oggi non lo e').
3. `Clip`, ritiro: cancellare `app/Http/Livewire/Card/Video/Clip.php`, `_components.json`, `.gitkeep`; la cartella `app/Http/Livewire` sparisce. Nessun gemello da scrivere: senza chiamanti, vista e ascoltatore non c'e' funzione da portare. Se serve modificare `title` e `subtitle` di un modello da modale, e' un `EditAction` Filament con schema sulla risorsa proprietaria del modello, fuori da Media.
4. Dopo l'esecuzione aggiornare [12.1](raccolta-storie-e-requisiti.md#12-1-media-clip-not-widget-story-2888cf21e0), [debug-calls-removal-media](raccolta-storie-e-requisiti.md#debug-calls-removal-media-story-335851bf21) e `docs/bmad/livewire-inventory.md` con lo stato reale, e rimisurare dopo il prossimo pull: `Clip.php` e' gia' tornato una volta.
Rischio: basso; l'unico cambiamento di comportamento e' che una futura registrazione di `Webm` non sara' piu' possibile.

## Acceptance criteria

- [ ] `git grep -nw Webm -- Modules ':!*.md' ':!coverage.xml' | wc -l` stampa `0` (variante A; oggi `7`); controprova: `git grep -nw PowerPoint -- Modules/Media/app ':!*.md' | wc -l` stampa un numero maggiore di zero.
- [ ] `/usr/bin/find Modules/Media/app -maxdepth 1 -type d -name conversions | wc -l` stampa `0` (oggi `1`).
- [ ] `/usr/bin/find Modules/Media -type d \( -path '*/app/Http/Livewire' -o -path '*/app/Livewire' \) | wc -l` stampa `0` (oggi `1`); controprova: `/usr/bin/find Modules/Media -type d -path '*/app/Http' | wc -l` stampa `1` (`app/Http` ha altro: Controllers, Middleware, Requests).
- [ ] `git grep -nE "Card\\\\Video\\\\Clip" -- Modules Themes ':!*.md' | wc -l` stampa `0`.
- [ ] `grep -c "Webm" Modules/Media/tests/Unit/Conversions/GeneratorsAndAttachmentDataTest.php` stampa `0`, mentre il test di `PowerPoint` resta.
- [ ] PHPStan gated su `Modules/Media/app/Conversions` e sul test: exit 0.

## Verifica

- I comandi degli AC, con le controprove indicate.
- `php -l` sul test toccato e PHPStan col gate dei Vincoli.
- Dopo la guardia DB: Pest sul solo `Modules/Media/tests/Unit/Conversions/GeneratorsAndAttachmentDataTest.php` (gruppo `no-media-db`, solo memoria), atteso "passed" per i test rimasti.
- Verifica funzionale dell'anteprima video: fuori da questa story, serve ffmpeg (`command -v ffmpeg` in produzione).

## Vincoli

- PHPStan: unica config `laravel/phpstan.neon`, la modifica solo l'utente; mai altri `.neon`, mai `-c`/`--level`, nessun baseline/ignore. Ogni invocazione passa dal gate condiviso: `cd laravel && flock -w 1500 /tmp/claude-1000/-mnt-nas07-var-www--bases-base-quaeris-fila5/aeabb365-8395-48f4-b7d4-9fbb17ad85d3/scratchpad/phpstan-gate.lock nice -n 10 ./vendor/bin/phpstan analyse <path...> --memory-limit=2G --no-progress --error-format=raw` (max ~8 file o un modulo; `analyse Modules` intero solo dopo il "run completo finito" dell'altra sessione).
- Pest e PHPUnit FERMI: il 2026-10-20 `RefreshDatabase` ha fatto `migrate:fresh` su `quaeris_data_test`. Si riprende solo quando la guardia DB e' dentro (story `laravel/Modules/Xot/docs/stories/test-database-guard.story.md`) e l'utente ha confermato che i DB `*_test` sono usa-e-getta. Fino ad allora la verifica e' PHPStan + `php -l` + lettura.
- Concorrenza: altre sessioni scrivono nello stesso repo. Prima di scrivere un file esistente: `bashscripts/lock/check.sh <f> && [ $(( $(date +%s) - $(stat -c %Y <f>) )) -gt 120 ] && bashscripts/lock/lock.sh <f>`; un solo agente PHP per modulo; niente commit, reset, checkout, stash.
- zsh non divide `$VAR` in argomenti: usa array (`A=(x y); cmd $A`) o `xargs -a`. Un pattern `rg` che inizia con `-` richiede `-e`. Un `0` va sempre controprovato (rg -P piu' un secondo metodo).
- Docs: artefatti BMAD solo in `laravel/Modules/<M>/docs/`; nomi senza date; nessun Service (`app/Services` vietata, logica in Spatie QueueableAction con `execute()`); Filament: solo basi `XotBase*`, logica nelle Actions, nessuna stringa UI hardcoded (chiavi in `lang/`).
- Specifici: non toccare `laravel/config/media-library.php` (i generatori registrati restano quelli di Spatie); non ricreare cartelle Livewire; prima di cancellare rimisurare i chiamanti il giorno stesso.

## Decisioni aperte

1. `Webm`: cancellare (raccomando) o completare.
2. `PowerPoint`: cancellare, registrare o lasciare; oggi non e' in `image_generators` ed e' fuori da questa story. Raccomando di decidere insieme a `Webm`, per lo stesso criterio.
3. Se in produzione serve davvero un'anteprima di video: verificare che ffmpeg esista; e' una domanda di operations, non di codice.

## Come ripartire

1. `cd /mnt/nas07/var/www/_bases/base_quaeris_fila5/laravel && git grep -nw Webm -- Modules ':!*.md' ':!coverage.xml'` e il `find` di `app/Http/Livewire`, per rimisurare.
2. Chiedere all'utente le decisioni 1 e 2; poi, sotto lock, cancellare nell'ordine: test su Webm, `Webm` (due copie), `PowerPoint` minuscolo, `Clip` e cartella.
3. Eseguire gli AC, `php -l`, PHPStan col gate; aggiornare 12.1, la story di debug e l'inventario.


<a id="services-to-actions-media-story-88fcb58dd4"></a>

## STORY  Services -  Actions nel modulo Media (residui VideoStream e SubtitleService)

Fonte `stories/services-to-actions-media.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "[STORY] Services -> Actions nel modulo Media (residui VideoStream e SubtitleService)"
type: story
status: done
priority: medium
created: 2026-10-08
updated: 2026-10-08
module: Media
tags: [bmad, services, queueable-actions, no-services-rule, subtitle, video-stream, cleanup]
qmd: "media VideoStream SubtitleService residui StreamVideoAction ParseSubtitleXmlAction ConvertSrtToVttAction exit queueable"
related:
  - ./media-services-to-actions.story.md
  - ../../../../bmad-output/epic-code-standards-services-mixed-const.md
  - ../../../../bashscripts/ai/wiki/rules/no-services-rule.md
~~~

</details>

Testo uguale o quasi a [Services -> Actions nel modulo Media](../argomenti/storie-concluse.md#0051-services-to-actions-media-6a54e531c3). Originale: `git show f6c6bfbc93:laravel/Modules/Media/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**Services -> Actions nel modulo Media**


<a id="xotbaseresourcetable-model-audit-media-batch-story-397680ba61"></a>

## XotBaseResourceTable: dichiarare $model esplicito e verificare colonne reali

Fonte `stories/xotbaseresourcetable-model-audit-media-batch.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
qmd: "xotbaseresourcetable model audit media batch.story"
issues: []
discussions: []
title: "XotBaseResourceTable: dichiarare $model esplicito e verificare colonne reali"
type: story
module: Media
epic: null
story_id: null
slug: xotbaseresourcetable-model-audit-media-batch
status: done
cold_gate: null
created: '2026-09-11'
updated: '2026-09-11'
repository: "https://github.com/laraxot/module_media_fila5.git"
github_issue: null
github_discussion: null
estimated_effort: "1-2h"
blocked_by: []
blocks: []
supersedes: []
owned_scope:
  - "app/Filament/Resources/HasMediaResource/Tables/HasMediasTable.php (deleted 2026-09-11, see Follow-up)"
  - "app/Filament/Resources/MediaConvertResource/Tables/MediaConvertsTable.php"
  - "app/Filament/Resources/MediaResource/Tables/MediasTable.php (deleted 2026-09-11, see Follow-up)"
  - "app/Filament/Resources/MediaResource/Tables/MediaTable.php"
  - "app/Filament/Resources/TemporaryUploadResource/Tables/TemporaryUploadsTable.php"
  - "tests/Unit/MediaFilamentAndActionsTest.php"
related:
  - "app/Filament/Resources/MediaResource.php"
  - "app/Filament/Resources/MediaConvertResource.php"
  - "app/Filament/Resources/TemporaryUploadResource.php"
  - "app/Filament/Resources/HasMediaResource/RelationManagers/MediaRelationManager.php"
~~~

</details>

Testo uguale o quasi a [XotBaseResourceTable: dichiarare $model esplicito e verificare colonne reali](../argomenti/storie-concluse.md#0027-xotbaseresourcetable-model-audit-media-batch-915bab357e). Originale: `git show f6c6bfbc93:laravel/Modules/Media/docs/wiki/reference/raccolta-storie-e-requisiti-parte-a.md`.

Righe presenti solo qui:


**XotBaseResourceTable: dichiarare $model esplicito e verificare colonne reali**


<a id="bmad-method-58f06866a8"></a>

## BMAD Method v6.3 operativo nel progetto

Fonte `wiki/bmad-method.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "BMAD Method v6.3 operativo nel progetto"
module: "Media"
type: concept
tags: [bmad, method]
created: 2026-07-14
updated: 2026-07-14
qmd: "bmad method"
related:
  - "./webm.md"
status: draft
~~~

</details>

# BMAD Method v6.3 operativo nel progetto

## Regola pratica

BMAD non e' un generatore casuale di codice: e' il processo di delivery. Prima si sceglie il track, poi si produce il minimo artefatto utile, poi si implementa con story verificabili.

## Track da usare

- Quick Flow: bug fix, manutenzioni piccole, refactor localizzati, modifiche chiare gia' comprese.
- BMad Method: feature di prodotto, dashboard, workflow utente, cambiamenti con requisiti e architettura da allineare.
- Enterprise: compliance, multi-tenant, sicurezza, integrazioni critiche, impatti cross-progetto.

## Flusso obbligatorio quando il task non e' banale

1. Consultare LLM Wiki/QMD prima di toccare codice o documentazione.
2. Invocare `bmad-help` se lo stato del lavoro non e' evidente.
3. Usare chat/contesto fresco per ogni workflow BMAD sostanziale.
4. Per BMad Method: `bmad-create-prd` -> `bmad-create-architecture` -> `bmad-create-epics-and-stories` -> `bmad-check-implementation-readiness` -> `bmad-sprint-planning` -> `bmad-create-story` -> `bmad-dev-story` -> `bmad-code-review`.
5. Per Quick Flow: `bmad-quick-dev`, ma solo se scope e impatti sono realmente contenuti.
6. Aggiornare `docs/wiki` del modulo/tema coinvolto e reindicizzare con QMD.

## Regole Laraxot da mantenere

- Non creare nuovi moduli: riusare quelli esistenti.
- Git forward-only: leggere la storia e' consentito, tornare indietro con checkout/reset/revert no, salvo richiesta esplicita.
- Prima di operazioni GitHub o sincronizzazione git: `git remote -v`.
- Logica applicativa in Actions/Queueable Actions, non in Services.
- Quality gate proporzionati al cambio; per PHP almeno `php -l`, PHPStan mirato e `git diff --check`.

## LLM Wiki locale

- Raw ufficiale BMAD: `docs/raw/bmad/llms-full.txt`.
- Sintesi progetto: `docs/wiki/bmad-method-v63.md`.
- Ogni modulo/tema mantiene questa nota in `docs/wiki/bmad-method.md` come promemoria operativo.
