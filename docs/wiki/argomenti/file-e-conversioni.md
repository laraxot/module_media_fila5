---
title: "Media · File, immagini e conversioni"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, media, file-e-conversioni]
qmd: "Media File, immagini e conversioni"
---

# Media · File, immagini e conversioni

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Audit approfondito — Media](#media-audit-1fd2895c2f) · `bmad/audits/media-audit.md` · stato review
- [Media module — Livewire → Filament widget (superato)](#livewire-widget-conversion-variante-del-modulo-14c455b8e5) · `bmad/livewire-widget-conversion-variante-del-modulo.md` · stato active
- [ECC audit operativo — Media](#media-ecc-audit-cbe9c17030) · `ecc/media-ecc-audit.md` · stato review
- [Utilizzo di Laravel-FFMpeg nel Modulo Media](#ffmpeg-usage-d396569b4b) · `ffmpeg-usage.md`
- [Topic convert-video](#convert-video-7cdb65cbbe) · `wiki/topics/convert-video.md` · stato active
- [Topic get-video](#get-video-9e8b6a67b4) · `wiki/topics/get-video.md` · stato active
- [Topic media-relation](#media-relation-74fd3bfe2c) · `wiki/topics/media-relation.md` · stato active
- [Topic s3test-corrections](#s3test-corrections-88ef44c403) · `wiki/topics/s3test-corrections.md` · stato active
- [Topic test-s3](#test-s3-c9b883ad51) · `wiki/topics/test-s3.md` · stato active

<a id="media-audit-1fd2895c2f"></a>

## Audit approfondito — Media

Fonte `bmad/audits/media-audit.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Audit approfondito modulo Media"
type: audit
status: review
updated: 2026-11-16
module: Media
qmd: "audit approfondito Media inventario policy Filament Actions AwsTest S3Test senza guard TemporaryUpload prunable commentato Media id cast string bigint cancellazione fisica StreamVideoAction ConvertController codice morto PHPStan Pest"
related:
  - ../audit.md
  - ../piano-miglioramento.md
  - ../purpose.md
  - ../architecture.md
  - ../epics.md
  - ../../ecc/media-ecc-audit.md
  - ../stories/0069-module-bmad-audit.story.md
~~~

</details>

#### Metodo

Source-first, 2026-11-16: inventario filesystem, `rg -n` con `path:line`, lettura di policy, pagine del cluster `Test`, `TemporaryUpload`, `StreamVideoAction`, `ConvertController`, migration; `php artisan model:prune --pretend --model=…` (sola lettura); PHPStan sul modulo; Pest sullo scratch DB del repo. La documentazione è stata trattata come ipotesi: **dove codice e docs divergono vince il codice.** Nessuna UI o screenshot inventati; nessun comportamento a runtime del pannello è stato provato in un browser.

#### Scopo (perché esiste)

Media custodisce i file che fanno da prova a una decisione e li rende utilizzabili nei formati che servono, senza che il dominio sappia di dischi e conversioni ([purpose.md](../reference/raccolta-storie-e-requisiti.md#purpose-700e645eb4)). Criteri usati: (1) un file-prova non si perde; (2) i caricamenti mai confermati si ripuliscono con una regola; (3) un'operazione sul bucket la fa solo chi è autorizzato; (4) il modello rispecchia lo schema.

#### Inventario misurato

| Area | Conteggio | Come |
|---|---:|---|
| PHP in `app/` | 127 | `find app -name '*.php'` |
| PHP in `tests/` / `*Test.php` | 47 / 41 | |
| Models top-level | 4 | `BaseModel`, `Media`, `MediaConvert`, `TemporaryUpload` (+ 1 `.backup-…` in `app/Models`) |
| Policy | 4 file | `MediaBasePolicy` (abstract, `before()`) + `MediaPolicy`, `MediaConvertPolicy`, `TemporaryUploadPolicy` |
| Filament Resource | 3 | `Media`, `MediaConvert`, `TemporaryUpload` |
| Pagine di Resource / pagine del cluster `Test` | 15 / 2 | `AwsTest`, `S3Test` |
| Widget | 1 | `MediaResource/Widgets/ConvertWidget` |
| Actions | 51 | `find app/Actions -name '*.php'` |
| Services | **0** | nessuna directory `app/Services` |
| Migration | 5 | 2 `create_medias_table` (`2022_01_01_000011`, `2026_07_23_150000`) |
| Lang IT | 24 file | (un conteggio precedente indicava 48: errato) |
| Marker conflitto / `RefreshDatabase` / `migrate:fresh` | 0 / 0 / 0 | |
| `strict_types` mancante | 0 | |
| `@phpstan-ignore` in `app/` | 2 | `Actions/Video/ConvertVideoByMediaConvertAction.php:55`, `ConvertVideoByConvertDataAction.php:47` |
| `return true` in Policy | 2 | solo `MediaBasePolicy::before()` (`:17,:22`): bypass `super-admin`/`media::admin` voluto |
| Doc `.md` in `docs/` | 512 | 16 senza frontmatter, 31 con nome maiuscolo/datato |

Consumatori fuori modulo (file con `use Modules\Media\`, esclusi i test): Notify 8, User 4, Rating 2, IndennitaResponsabilita 1, Progressioni 1, Ptv 1, Xot 1. **Activity e Lang non usano Media.**

#### Quadro per area

| Area | Evidenza | Sev |
|---|---|---|
| Pagine `AwsTest`/`S3Test` | scrivono e cancellano oggetti sul bucket, mostrano prefisso chiave e bucket; nessun `canAccess` | **P1** |
| `TemporaryUpload` | `MassPrunable` senza `prunable()`: `model:prune` → `LogicException` (verificato) | **P1** |
| `Media::id` | cast `string` su PK bigint; test fallisce | **P1** |
| Cancellazione | `DeleteAction` senza `SoftDeletes`: contraddice lo scopo «prova» | **P1** |
| `StreamVideoAction`, `ConvertController`, Request S3 | 0 caller in produzione; autorizzazione aggirabile se cablata | **P1** (latente) |
| Docs vs codice | architecture con 6 classi inesistenti; purpose con numeri e «zero Widget» errati | **P1** |
| Hardcoded, ignore, junk, debug, `$guarded=[]`, test «coverage» | vedi P2 | P2 |

<a id="media-audit-1fd2895c2f-finding"></a>

#### Finding

<a id="media-audit-1fd2895c2f-p1-1--le-pagine-di-diagnostica-awss3-operano-sul-bucket-senza-autorizzazione-esplicita"></a>

##### P1-1 — Le pagine di diagnostica AWS/S3 operano sul bucket senza autorizzazione esplicita

- `app/Filament/Clusters/Test/Pages/AwsTest.php:345,360` — il test «S3 File Operations» esegue `putObject` e `deleteObject` sul bucket configurato (`filesystems.disks.s3`); `:256-258` mostra prefisso (8 caratteri) di `AWS_ACCESS_KEY_ID`, regione e bucket; `S3Test.php:285-286` mostra prefisso chiave e presenza del secret.
- Nessuna delle due pagine né il cluster `Test` (`Filament/Clusters/Test.php`) definisce `canAccess()` o usa `SuperAdminOnlyTrait` (`rg canAccess app` in Media → 0); `XotBasePage` non lo impone. Il trait di Xot esiste ed è il pattern già usato da Job/Xot (`Xot/app/Filament/Traits/SuperAdminOnlyTrait.php`).
- Effetto atteso: chiunque entri nel pannello Media può avviare scritture/cancellazioni di prova sul bucket di produzione e leggere dettagli di configurazione. **Non provato a runtime**; prerequisito: poter entrare nel pannello.

**Fix:** `SuperAdminOnlyTrait` su `AwsTest` e `S3Test` (o sul cluster); Pest `actingAs` utente senza ruolo → 403.

<a id="media-audit-1fd2895c2f-p1-2--temporaryupload-non-viene-mai-ripulito-prunable-commentato"></a>

##### P1-2 — `TemporaryUpload` non viene mai ripulito (`prunable()` commentato)

- `app/Models/TemporaryUpload.php:82` — `use MassPrunable;` ma `prunable()` è commentato (`:241-244`, con nota «Call to an undefined method … ::old()»).
- **Verificato:** `php artisan model:prune --pretend --model='Modules\Media\Models\TemporaryUpload'` → `LogicException: Please implement the prunable method on your model.` (`MassPrunable.php:50`).
- Effetto sullo scopo (criterio 2, purpose § 2): i file caricati e mai confermati si accumulano; nessuna regola di scadenza. Inoltre qualunque job di prune che includa il modello fallisce.

**Fix:** implementare `prunable()` (scadenza esplicita, es. 24 h) con scope `old()` corretto, loggando i record rimossi; Pest sul prune.

<a id="media-audit-1fd2895c2f-p1-3--mediaid-è-cast-a-string-ma-la-chiave-è-bigint"></a>

##### P1-3 — `Media::id` è cast a `string` ma la chiave è bigint

- `app/Models/Media.php:144` e `app/Models/BaseModel.php:21` — `'id' => 'string'`; `database/migrations/2022_01_01_000011_create_medias_table.php:23` e `2026_07_23_150000_create_medias_table.php:23` — `$table->id()` (bigint auto-increment).
- Pest `Modules/Media/tests/Unit/Models` su scratch DB: **49 pass, 1 fail** — `tests/Unit/Models/MediaTest.php:369` («media has casts») si aspetta `'id' => 'integer'`, il modello dà `'string'`; lo stesso file asserisce `expect($media->id)->toBeGreaterThan(0)` (`:342`).
- Effetto: `$media->id` è una stringa per una chiave intera; i confronti stretti con interi (`===`, `in_array(..., true)`) falliscono in silenzio. Chi ha ragione, test o modello, va deciso (D-2): lo schema dice intero.

**Fix:** togliere il cast `id` da `Media` (lasciando `Model` gestire `int`), oppure aggiornare il test se esiste un motivo documentato per la stringa. 14 test restano «pending» dopo il primo fallimento (`--stop-on-failure`).

<a id="media-audit-1fd2895c2f-p1-4--cancellazione-fisica-degli-allegati-contraddice-lo-scopo-prova"></a>

##### P1-4 — Cancellazione fisica degli allegati: contraddice lo scopo «prova»

- `app/Filament/Resources/MediaResource/Tables/MediaTable.php:90` — `'delete' => DeleteAction::make()->requiresConfirmation()`; `Pages/EditMedia.php:23` — `DeleteAction::make()`.
- `Media` non usa `SoftDeletes` (`rg SoftDeletes app` → 0; compare solo come `@property $deleted_at`/cast, `Media.php:75,148`); `MediaPolicy.php:47-50` consente `delete` con il solo permesso `media.delete`.
- Dal purpose § 1: un allegato che motiva un'esclusione o un'indennità è **prova**; la cancellazione fisica distrugge la motivazione. Non esiste distinzione fra media «di lavoro» (rigenerabili) e «documentali» (unici). Cosa succeda ai file su disco alla cancellazione è dedotto dalla libreria `spatie/laravel-medialibrary`, **non provato**.

**Fix (D-3):** collection «documentale» con sola cancellazione logica; `delete` ammesso solo sulle collection rigenerabili.

<a id="media-audit-1fd2895c2f-p1-5--codice-senza-caller-che-se-cablato-è-insicuro"></a>

##### P1-5 — Codice senza caller che, se cablato, è insicuro

- `app/Actions/Stream/StreamVideoAction.php:71` — l'autorizzazione è applicata solo se `$media !== null && Auth::check()`: con `$media = null` o utente non autenticato **nessun controllo**, e `$disk`/`$path` sono arbitrari (`:79` `exists($path)`); anche quando c'è, vale solo `created_by == utente` o `super-admin`, non la policy (`media::admin` escluso). Lo stream scrive con `echo` e termina con `exit` (`:123,133,161,176`), fuori dal ciclo di risposta di Laravel. La prima analisi lo classificava P0; qui è P1 latente perché non ha caller. Callers: nessuno in `app/` di alcun modulo (`rg` → solo `tests/…Coverage…Test.php`).
- `app/Http/Controllers/ConvertController.php:17` — `view('media::convert')` senza dati, mentre `resources/views/convert.blade.php:12` usa `{{ $id }}`: variabile non definita. `routes/web.php` e `routes/api.php` sono vuoti: il controller non è raggiungibile.
- `app/Http/Requests/CreateTemporaryUploadFromDirectS3UploadRequest.php` — nessun caller in `app/`, nessun `authorize()` (default dei `FormRequest`: `true`).

**Fix:** cancellare le 3 classi o cablarle con policy; se si cabla lo streaming, autorizzare sempre via `Gate`.

<a id="media-audit-1fd2895c2f-p1-6--documentazione-che-contraddice-il-codice"></a>

##### P1-6 — Documentazione che contraddice il codice

- `docs/bmad/architecture.md` (versione precedente) elencava `UploadMediaAction`, `ProcessMediaAction`, `DeleteMediaAction`, `MediaCollections`, `MediaItem`, `CollectionResource` (**non esistono**: `find app -name '<nome>*.php'` → 0 per tutte), «streaming HLS/DASH» e «watermark automatico» (nessuna Action dedicata) e «usato da Activity, Lang» (non importano Media). Riscritta: [architecture.md](../reference/raccolta-storie-e-requisiti.md#architecture-93fb08bfac).
- `docs/bmad/purpose.md`: «Zero Widget» (esiste `ConvertWidget`), «49 Action / 124 file PHP» (ora 51 / 127). Aggiornato con la sezione di stato.
- `decision-log.md` ed `epics.md` erano template; sistemati.

##### P2

- **Stringhe letterali nel modulo.** `Filament/Clusters/Test/Pages/AwsTest.php:55,71,92,113,135` (`->description`/`->label` in inglese), `:308-557` (titoli notifica in inglese), `Filament/Actions/Table/ConvertAction.php:21` `->tooltip('convert')`.
- **Soppressioni PHPStan.** 2 `@phpstan-ignore-next-line method.notFound` (`ConvertVideoByMediaConvertAction.php:55`, `ConvertVideoByConvertDataAction.php:47`) in un progetto «senza baseline: gli errori vanno corretti».
- **Junk.** `app/Models/BaseModel.php.backup-20251015-092511`, `app/Actions/Image/SvgExistsAction.to_xot`, `app/Console/Commands/_components.json`.
- **Debug.** `Console/Commands/ConvertVideoCommand.php:26-27` `print_r` di disco e file.
- **`TemporaryUpload::$guarded = []`** (`:99`): assegnazione di massa totale su un modello alimentato da richieste di upload; oggi nessun caller visibile lo riempie da input (`rg` → nessuno).
- **Test.** 2 `->todo()` con closure vuota (`MediaActionsCoverageTest.php:55,71`); 5 file «coverage» (`Media{HighestMiss,GapCloser,GapAttack}Coverage…`, `MediaCoverage100RemainingTest`, `ModuleCoverageBoostTest`: 719 righe) nominati per la percentuale.
- **Action senza caller.** `ConvertVideoAction`, `ConvertVideoByConvertDataAction` (percorso FFmpeg) e `AttachMediaAction`: nessun riferimento in `app/` di alcun modulo (`rg` → solo `tests/`); la conversione raggiunta oggi passa da `ConvertVideoByMediaConvertAction` (`Filament/Actions/Table/ConvertAction.php`, `MediaConvertsTable.php`).
- **Migration doppia.** Due `create_medias_table` (2022 e 2026): sicure se `tableCreate()` salta a tabella esistente, ma ridondanti.

#### Verificato e non è un finding

- Resource su base Xot (`XotBaseResource`/`XotBasePage`).
- Policy: `MediaBasePolicy::before()` con bypass `super-admin`/`media::admin`; le tre figlie decidono per permesso (`media.viewAny`, `media.delete`, `media.forceDelete`, …), nessun `return true`.
- 0 SQL grezzo, 0 `property_exists`, 100% `strict_types`, 0 marker, 0 `RefreshDatabase`.
- `env()` solo in commenti (`Datas/CloudFrontData.php:19-27`).

<a id="media-audit-1fd2895c2f-gate"></a>

#### Gate

| Gate | Esito |
|---|---|
| PHPStan `Modules/Media` (`php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/Media --no-progress`) | **0 errori** (exit 0) |
| Pest `Modules/Media/tests/Unit/Models` (scratch DB, host 127.0.0.1) | **parziale: 49 pass, 1 fail** (`MediaTest.php:369`, P1-3), 14 pending dopo lo stop; resto della suite non eseguito per carico macchina (load ≈ 50) |

Nessun `migrate:fresh`, nessun `--force`, nessun `RefreshDatabase` lanciati dall'audit. Suite completa, solo fuori dalla produzione e con DB testing raggiungibile:

```bash
cd laravel
./vendor/bin/pest Modules/Media/tests --no-coverage
```

#### Piano

[piano-miglioramento.md](prodotto-e-roadmap.md#piano-miglioramento-de30e1ee26) · [epics.md](../reference/raccolta-storie-e-requisiti.md#epics-b7fd8ae987) · [decision-log.md](../reference/raccolta-storie-e-requisiti.md#decision-log-844831935a).

#### Riferimenti

[Sintesi](documentazione-e-agenti.md#audit-47e20ca7c9) · [ECC](#media-ecc-audit-cbe9c17030) · [Story](storie-aperte.md#0069-module-bmad-audit-c3c450aad1) · [Brainstorming](../reference/raccolta-storie-e-requisiti.md#brainstorming-7630b6d385)


<a id="livewire-widget-conversion-variante-del-modulo-14c455b8e5"></a>

## Media module — Livewire → Filament widget (superato)

Fonte `bmad/livewire-widget-conversion-variante-del-modulo.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
document_type: story
status: active
updated: 2026-12-16
title: "Puntatore — Media Livewire → Filament widget"
canonical: ./livewire-inventory.md
superseded: true
related:
  - ./livewire-inventory.md
created: 2026-12-16
~~~

</details>

> **Variante arrivata con la sincronizzazione del modulo, non riconciliata.** Collide per maiuscole con `livewire-widget-conversion.md` (stessa cartella) e il contenuto e' diverso, quindi non e' stata fusa: rinominata, nulla e' stato perso. Chi cura il modulo decide cosa tenere (story 1810, voce 1206).

**Canone:** [livewire-inventory.md](../reference/raccolta-storie-e-requisiti.md#livewire-inventory-2296922195).

Questo documento (2026-08-25) proponeva di convertire `Clip` (`Modules/Media/app/Http/Livewire/Card/Video/Clip.php`) in un `MediaVideoWidget` sotto `Media/Filament/Widgets/Videos/`, sulla base dell'unica considerazione "il componente gestisce la riproduzione di video nel modulo Media", senza verificare se e dove Clip fosse effettivamente montato.

Verifica successiva (21/09/2026, vedi [livewire-inventory.md](../reference/raccolta-storie-e-requisiti.md#livewire-inventory-2296922195)): zero hook nel panel provider Filament del modulo (`Modules/Media/app/Providers/Filament/AdminPanelProvider.php`, 20 righe, nessun `renderHook`), zero `@livewire('card.video.clip')` o `<livewire:...>` in tutto il repository, zero rotta dedicata, zero vista di supporto per il `render()` del componente (che cercherebbe una vista `.../card.video.clip.edit` inesistente). `Clip` è codice orfano, non un componente da convertire in widget: costruire un widget nuovo per codice senza consumatori avrebbe aggiunto superficie invece di ridurla.

Non è stato scritto nessun `MediaVideoWidget`. Non seguire più i checkbox di questo file (`project-context.md`, `tech-spec-media-widgets.md`, `epics.md`, `10.1.media-video-widget.story.md`): sono stati sostituiti dalla story [`12.1.media-clip-not-widget.story.md`](storie-concluse.md#0076-media-clip-not-widget-f7ddb9beab), che chiude la questione con verdetto negativo.


<a id="media-ecc-audit-cbe9c17030"></a>

## ECC audit operativo — Media

Fonte `ecc/media-ecc-audit.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ECC audit operativo — Media"
type: ecc-audit
status: review
updated: 2026-11-16
module: Media
qmd: "ECC audit Media verification security testing laravel checklist security-review clean-code verification-loop inventario misurato finding guard prunable cast id"
related:
  - ./00-index.md
  - ../bmad/audits/media-audit.md
  - ../bmad/audit.md
~~~

</details>

#### Contratto PTVX

ECC non sostituisce `AGENTS.md`/BMAD. Ogni finding: story BMAD, lock, fix alla causa, PHPStan + Pest, aggiornamento docs/QMD. Dettaglio: [audit profondo](#media-audit-1fd2895c2f).

#### Checklist (stato misurato 2026-11-16)

| Skill ECC | Stato | Evidenza |
|---|---|---|
| `clean-code` | **aperto** | 3 Action e 3 classi HTTP senza caller; junk (`.backup-…`, `.to_xot`); `print_r` in `ConvertVideoCommand` |
| `security-review` | **aperto — 0 P0, 3 P1** | pagine `AwsTest`/`S3Test` senza guard; `StreamVideoAction` con controllo aggirabile (latente); cancellazione fisica |
| `laravel-verification` | **aperto** | `TemporaryUpload::prunable()` commentato → `model:prune` fallisce; cast `id` ≠ schema |
| `verification-loop` | PHPStan: 0 errori — Pest: parziale (49 pass / 1 fail su `tests/Unit/Models`) | |
| `tdd-workflow` | **aperto** | 5 file «coverage» (719 r.), 2 `->todo()` vuoti |
| `context-engineering` | in uso | QMD/graphify prima; registrare il perché dopo |
| `documentation-sync` | **fatto in questo giro** | architecture riscritta, decision-log/epics gap-fill, purpose con stato; 31/512 `.md` con nome non conforme |

#### Inventario misurato

| Voce | N |
|---|---:|
| app PHP | 127 |
| test PHP / `*Test.php` | 47 / 41 |
| Models / Policy / Resource | 4 / 4 / 3 |
| Pagine Resource / pagine cluster `Test` / Widget | 15 / 2 / 1 |
| Actions / Services | 51 / 0 |
| Migration | 5 |
| Lang IT | 24 |
| `return true` in Policy | 2 (`before()`) |
| `@phpstan-ignore` | 2 |
| Marker conflitto | 0 |

#### Gate osservati

- PHPStan `Modules/Media` (`--no-progress`): **0 errori**.
- Pest `Modules/Media/tests/Unit/Models` su scratch DB: **49 pass, 1 fail** (cast `id`, [P1-3](#media-audit-1fd2895c2f-p1-3--mediaid-è-cast-a-string-ma-la-chiave-è-bigint)).
- `php artisan model:prune --pretend --model='Modules\Media\Models\TemporaryUpload'`: `LogicException` (sola lettura).

#### Anti-pattern vietati (stato)

`migrate:fresh`: 0; `RefreshDatabase`: 0; `@phpstan-ignore`: 2; `dd()`: 0; `->label()`/titoli letterali: ≥ 12 in `AwsTest`, 1 in `ConvertAction`; `$guarded = []`: 1 (`TemporaryUpload.php:99`).

Regole sempre valide: niente baseline/`@phpstan-ignore` senza motivazione, niente test svuotati per silenziare errori,
mai `migrate:fresh` / `RefreshDatabase` / `--force`, niente date nel nome dei file docs, niente comportamento o
screenshot inventati.

#### Riferimenti

- [00-index](../reference/raccolta-funzionalita.md#00-index-747cd20276)
- [BMAD audit](documentazione-e-agenti.md#audit-47e20ca7c9)


<a id="ffmpeg-usage-d396569b4b"></a>

## Utilizzo di Laravel-FFMpeg nel Modulo Media

Fonte `ffmpeg-usage.md`

#### Introduzione

Il modulo Media utilizza la libreria [Laravel-FFMpeg](https://github.com/protonemedia/laravel-ffmpeg) versione 8.7.1 per gestire la conversione e la manipolazione di file video e audio. Questa libreria è un wrapper intorno a FFmpeg che si integra perfettamente con Laravel, sfruttando il sistema di gestione dei file di Laravel.

#### Struttura e Namespace

La versione 8.7.1 di Laravel-FFMpeg utilizza i seguenti namespace principali:

```php
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;
use ProtoneMedia\LaravelFFMpeg\MediaOpener;
use ProtoneMedia\LaravelFFMpeg\Exporters\MediaExporter;
use ProtoneMedia\LaravelFFMpeg\Exporters\EncodingException;
```

**Nota importante**: Nelle versioni precedenti, alcune classi come `MediaExporter` si trovavano nel namespace `FFMpeg`. Nella versione 8.7.1, queste classi sono state spostate nel namespace `Exporters`.

#### Funzionalità Principali

##### Conversione di Video

Il modulo Media fornisce la classe `ConvertVideoAction` per convertire facilmente i video da un formato all'altro:

> **Pattern canonico Laraxot/Media**  
> Tutte le conversioni devono seguire il flusso ufficiale del pacchetto:
> `FFMpeg::fromDisk()->open()->export()->toDisk()->inFormat()->save()`, eseguite dentro una Spatie QueueableAction, senza mai usare `shell_exec` o comandi FFmpeg manuali.

```php
// Iniezione dell'azione in un controller o in un altro servizio
public function __construct(ConvertVideoAction $convertVideoAction)
{
    $this->convertVideoAction = $convertVideoAction;
}

// Utilizzo dell'azione
$videoUrl = $this->convertVideoAction->execute(
    'public',          // nome del disco di storage
    'input/video.mp4', // percorso del file video di input
    'output/video.mp4' // percorso del file video di output
);
```

##### Processo di Conversione

La conversione di un video utilizza il seguente flusso:

1. Inizializzazione con `FFMpeg::fromDisk($disk)`
2. Apertura del file con `open($filePath)`
3. Preparazione per l'esportazione con `export()`
4. (Opzionale) Registrazione del progresso con `onProgress($callback)`
5. Impostazione del disco di output con `toDisk($disk)`
6. Impostazione del formato di output con `inFormat($format)` (es. `X264`, `WebM`, `CopyFormat` per export senza transcodifica)
7. Salvataggio del file convertito con `save($outputPath)` (senza concatenare altre chiamate dopo `save()`)

Per esportazioni HLS si utilizza invece il builder dedicato `exportForHLS()`:

1. `FFMpeg::fromDisk($disk)->open($filePath)`
2. `exportForHLS()`
3. Configurazione dei bitrate con oggetti `X264` (es. `setKiloBitrate(250)`, `setKiloBitrate(500)`, …)
4. (Opzionale) `setSegmentLength()` e `setKeyFrameInterval()`
5. `addFormat($format[, $callback])` per risoluzioni diverse e filtri per formato
6. `save('playlist.m3u8')`

#### Gestione degli Errori

Laravel-FFMpeg fornisce la classe `EncodingException` per gestire le eccezioni durante il processo di encoding. Questa classe estende `FFMpeg\Exception\RuntimeException` e fornisce metodi utili come `getCommand()` e `getErrorOutput()` per diagnosticare i problemi di conversione.

#### Esempio di Utilizzo Avanzato

Per implementare funzionalità più avanzate come l'elaborazione di video HLS (HTTP Live Streaming), il watermarking o l'estrazione di frame, consulta la [documentazione ufficiale](https://github.com/protonemedia/laravel-ffmpeg) della libreria.

##### Estrazione di Frame da un Video

```php
FFMpeg::fromDisk('videos')
    ->open('video.mp4')
    ->getFrameFromSeconds(10)
    ->export()
    ->toDisk('thumbnails')
    ->save('frame.png');
```

##### Applicazione di Filtri

```php
FFMpeg::fromDisk('videos')
    ->open('video.mp4')
    ->addFilter(function (\FFMpeg\Filters\Video\VideoFilters $filters) {
        $filters->resize(new \FFMpeg\Coordinate\Dimension(640, 480));
    })
    ->export()
    ->toDisk('converted_videos')
    ->inFormat(new \FFMpeg\Format\Video\X264)
    ->save('resized_video.mp4');
```

Per ridimensionamenti semplici è preferibile usare il metodo dedicato `resize($width, $height, $mode = 'fit')` disponibile direttamente sull'exporter, come mostrato nella documentazione ufficiale del pacchetto.

#### Configurazione

La configurazione di Laravel-FFMpeg si trova nel file `config/laravel-ffmpeg.php`. Questo file viene pubblicato durante l'installazione della libreria.

#### Risoluzione dei Problemi Comuni

##### Errore: Classe non trovata

Se ricevi un errore "Class not found" per classi come `MediaExporter`, verifica di utilizzare il namespace corretto. In Laravel-FFMpeg 8.7.1, molte classi sono state spostate in namespace specifici come `Exporters`.

##### Errore: Encoding Failed

Se la conversione fallisce, utilizza i metodi `getCommand()` e `getErrorOutput()` dell'eccezione `EncodingException` per diagnosticare il problema:

```php
try {
    // codice di conversione
} catch (EncodingException $e) {
    $command = $e->getCommand();    // comando FFmpeg eseguito
    $errorLog = $e->getErrorOutput(); // output completo dell'errore
}
```

#### Risorse Utili

- [Documentazione ufficiale di Laravel-FFMpeg](https://github.com/protonemedia/laravel-ffmpeg)
- [Documentazione di FFmpeg](https://ffmpeg.org/documentation.html)
- [Articolo: How to use FFmpeg in your Laravel projects](https://protone.media/en/blog/how-to-use-ffmpeg-in-your-laravel-projects)


<a id="convert-video-7cdb65cbbe"></a>

## Topic convert-video

Fonte `wiki/topics/convert-video.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic convert-video"
type: digest
status: active
qmd: "digest ceiling 100 convert-video"
~~~

</details>

Sintesi automatica di 5 documenti (chiave `convert-video`).

#### ConvertVideoAction

_Fonte: `contracts/convert-video-action.md`_

### ConvertVideoAction

Converte un video su un disco in X264 a 1000 kbps e restituisce l'URL del file prodotto. Codice: `app/Actions/Video/ConvertVideoAction.php:17-42`.

#### Input

- `string $disk_mp4`: disco di lettura e scrittura.
- `string $file_mp4`: video sorgente.
- `string $file_new`: percorso di destinazione sul disco.

#### Output

- `string`: URL del file (`FilesystemAdapter::url()`).

#### Invarianti

- **CONVERT-VIDEO-INV-1** — Il formato è `X264` con bitrate fisso di 1000 kbps.
  Test: `tests/Unit/Actions/MediaActionsCoverageTest.php:66-74` (solo classe e metodo).
- **CONVERT-VIDEO-INV-2** — L'URL restituito appartiene allo stesso disco di scrittura.
  Test: nessuno.

#### Effetti collaterali

- Esegue FFmpeg in modo sincrono e scrive `$file_new` sul disco.

#### Errori

- Le eccezioni di FFmpeg si propagano. `GetMediaExporterAction` lancia `RuntimeException` se la catena non restituisce un exporter.

#### ConvertVideoByConvertDataAction

_Fonte: `contracts/convert-video-by-convert-data-action.md`_

### ConvertVideoByConvertDataAction

Converte un video secondo un `ConvertData` (formato e nome di uscita) e restituisce il percorso del file prodotto. Codice: `app/Actions/Video/ConvertVideoByConvertDataAction.php:19-52`.

#### Input

- `ConvertData $data`: fornisce `exists()`, `getFFMpegFormat()`, `getConvertedFilename()`, `disk`, `file`.

#### Output

- `string`: il nome del file convertito (percorso, non URL).

#### Invarianti

- **CONVERT-VIDEO-BY-CONVERT-DATA-INV-1** — Sorgente inesistente → `Exception('Il file non esiste')` prima di ogni elaborazione.
  Test: `tests/Unit/Actions/MediaActionsCoverageTest.php:86-92` (solo struttura).
- **CONVERT-VIDEO-BY-CONVERT-DATA-INV-2** — Nome di uscita vuoto → `Exception`.
  Test: nessuno.

#### Effetti collaterali

- Esegue FFmpeg in modo sincrono con preset `ultrafast` e scrive l'output sul disco. Nessun aggiornamento del database.

#### Errori

- `Exception` generiche per sorgente mancante o nome di uscita vuoto. Le eccezioni di FFmpeg si propagano.

#### Non fa

#### ConvertVideoByMediaConvertAction

_Fonte: `contracts/convert-video-by-media-convert-action.md`_

### ConvertVideoByMediaConvertAction

Converte un video secondo `ConvertData` e aggiorna il record `MediaConvert` con il progresso, fino allo stato `completed`. Codice: `app/Actions/Video/ConvertVideoByMediaConvertAction.php:21-64`.

#### Input

- `ConvertData $data`: come in `ConvertVideoByConvertDataAction`.
- `MediaConvert $record`: il record da aggiornare; `converted_file` è il percorso di uscita.

#### Output

- `string`: `converted_file` del record.

#### Invarianti

- **CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-1** — Ad ogni avanzamento di FFmpeg il record riceve `percentage`, `remaining`, `rate`.
  Test: `tests/Unit/Actions/MediaActionsCoverageTest.php:104-110` (solo struttura).
- **CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-2** — Lo stato `completed` è scritto solo dopo un `save()` riuscito.
  Test: nessuno.
- **CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-3** — Sorgente inesistente o `converted_file` vuoto → `Exception`.
  Test: nessuno.

#### Effetti collaterali

- Un `UPDATE` sul record per ogni tick di progresso, più un `UPDATE` finale di `status`.
- FFmpeg eseguito in modo sincrono, file scritto sul disco.

#### Errori

#### ConvertVideoByMediaConvertAction

_Fonte: `wiki/actions/convert-video-by-media-convert.md`_

### ConvertVideoByMediaConvertAction

#### Panoramica
Azione per la conversione di video utilizzando FFMpeg con tracciamento del progresso tramite il modello MediaConvert.

#### Caratteristiche
- Conversione video con FFMpeg
- Tracciamento del progresso in tempo reale
- Notifiche Filament integrate
- Logging dettagliato
- Gestione delle code con QueueableAction
- Validazione dei dati di input

#### Miglioramenti PHPStan Livello 9
Le seguenti modifiche sono state apportate per soddisfare PHPStan livello 9:

1. Tipizzazione stretta dei parametri
2. Gestione type-safe dei formati video
3. Validazione dei dati di input in metodo dedicato
4. Gestione del progresso in metodo dedicato
5. Documentazione PHPDoc completa

#### Metodo Execute
```php
public function execute(ConvertData $data, MediaConvert $record): string
```

##### Parametri
- `$data`: Oggetto ConvertData contenente:
  - `disk`: Il disco di storage

#### ConvertVideoByConvertDataAction

_Fonte: `wiki/actions/convert-video.md`_

### ConvertVideoByConvertDataAction

#### Panoramica
Azione per la conversione di video utilizzando FFMpeg e dati di conversione specificati.

#### Caratteristiche
- Conversione video con FFMpeg
- Supporto per formati video personalizzati
- Monitoraggio del progresso della conversione
- Gestione delle code con QueueableAction
- Validazione dei dati di input

#### Miglioramenti PHPStan Livello 9
Le seguenti modifiche sono state apportate per soddisfare PHPStan livello 9:

1. Tipizzazione stretta dei parametri
2. Gestione type-safe dei formati video
3. Validazione dei dati di input
4. Gestione corretta delle eccezioni
5. Implementazione delle interfacce FFMpeg

#### Metodo Execute
```php
public function execute(ConvertData $data): string
```

##### Parametri
- `$data`: Oggetto ConvertData contenente:
  - `disk`: Il disco di storage
  - `file`: Il file video da convertire


<a id="get-video-9e8b6a67b4"></a>

## Topic get-video

Fonte `wiki/topics/get-video.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic get-video"
type: digest
status: active
qmd: "digest ceiling 100 get-video"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `get-video`).

#### GetVideoDurationAction

_Fonte: `contracts/get-video-duration-action.md`_

### GetVideoDurationAction

Restituisce la durata in secondi di un video sul disco. Codice: `app/Actions/Video/GetVideoDurationAction.php:14-25`.

#### Input

- `string $disk`, `string $file`.

#### Output

- `?int`: `null` se il file non esiste; altrimenti la durata restituita da `getDurationInSeconds()`.

#### Invarianti

- **GET-VIDEO-DURATION-INV-1** — File assente → `null`, senza avviare FFmpeg.
  Test: nessuno sul comportamento; `tests/Unit/Actions/MediaActionsCoverageTest.php:158-164` verifica solo classe e metodo.

#### Effetti collaterali

- Lettura del file tramite FFprobe. Nessuna scrittura.

#### Errori

- Le eccezioni di FFmpeg su file corrotto si propagano.

#### Non fa

- Non cachea il risultato.

#### GetVideoFrameContentAction

_Fonte: `contracts/get-video-frame-content-action.md`_

### GetVideoFrameContentAction

Restituisce il contenuto binario del fotogramma a un dato secondo, in cache per un'ora. Se FFmpeg fallisce restituisce un'immagine segnaposto. Codice: `app/Actions/Video/GetVideoFrameContentAction.php:17-49`.

#### Input

- `string $disk_mp4`, `string $file_mp4`: video.
- `int $time`: secondo del fotogramma.

#### Output

- `?string`: contenuto binario del frame; `''` se il file non esiste; contenuto di `img/video_not_exists.jpg` (disco `public_html`) se FFmpeg fallisce.

#### Invarianti

- **GET-VIDEO-FRAME-CONTENT-INV-1** — File assente → `''` senza avviare FFmpeg.
  Test: `tests/Unit/Actions/MediaActionsCoverageTest.php:140-146` (solo classe e metodo).
- **GET-VIDEO-FRAME-CONTENT-INV-2** — Il risultato, anche il placeholder, è salvato nel store `file` per 3600 secondi con chiave `Str::slug` di disco, file e secondo.
  Test: nessuno.

#### Effetti collaterali

- Scrittura nello store di cache `file`. Esecuzione FFmpeg quando la cache è vuota.

#### Errori

- Qualsiasi `Exception` di FFmpeg è catturata senza log e sostituita dal placeholder.
- Se il placeholder manca sul disco, `get()` lancia.

#### GetVideoScreenshotAction

_Fonte: `contracts/get-video-screenshot-action.md`_

### GetVideoScreenshotAction

Classe senza logica: dichiara solo la proprietà `$backoff = 3` e usa il trait `QueueableAction`. Codice: `app/Actions/Video/GetVideoScreenshotAction.php:12-21`.

#### Input

- Nessuno.

#### Output

- Nessuno.

#### Invarianti

- **GET-VIDEO-SCREENSHOT-INV-1** — La classe non espone `execute()`: una chiamata diretta fallisce con `Call to undefined method`.
  Test: `tests/Unit/Actions/MediaActionsCoverageTest.php:122-128` verifica solo la proprietà `backoff`.

#### Effetti collaterali

- Nessuno.

#### Errori

- `Error` di PHP alla chiamata di `execute()`.

#### Non fa

- Non genera screenshot. Nessun chiamante in `app/`, `Modules/` o `config/` (verificato con grep): è uno stub.


<a id="media-relation-74fd3bfe2c"></a>

## Topic media-relation

Fonte `wiki/topics/media-relation.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic media-relation"
type: digest
status: active
qmd: "digest ceiling 100 media-relation"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `media-relation`).

#### MediaRelationManager Documentation

_Fonte: `filament/relation-managers/media-relation-manager.md`_

### MediaRelationManager Documentation

#### Overview
Il `MediaRelationManager` è un gestore di relazioni Filament che gestisce le relazioni media seguendo le convenzioni Laraxot.

#### Caratteristiche

##### Relazioni
- `media`: Relazione principale con i media
- `model`: Relazione inversa con il modello associato

##### Azioni
- `AddAttachmentAction`: Azione per aggiungere nuovi allegati
  - Accessibile dall'header della tabella
  - Integrata con Spatie Media Library

##### Funzionalità
- Gestione polimorfiche dei media
- Supporto per upload multipli
- Integrazione con Spatie Media Library
- Interfaccia utente Filament standard

#### Utilizzo

##### Configurazione Base
```php
use Modules\Media\Filament\Resources\HasMediaResource\RelationManagers\MediaRelationManager;

class YourResource extends Resource
{

## MediaRelationManager

_Fonte: `relation_managers/media-relation-manager.md`_

# MediaRelationManager

## Descrizione
Questo file gestisce la relazione media all'interno del sistema Filament, seguendo le best practices di Laraxot.

## Modifiche Effettuate
- Risoluzione dei conflitti di merge
- Implementazione corretta delle azioni della tabella secondo le convenzioni Filament
- Aggiunta di tipizzazione stretta per i metodi
- Rimozione di codice duplicato

## Struttura
- Namespace: `Modules\Media\Filament\Resources\HasMediaResource\RelationManagers`
- Classe Base: `XotBaseRelationManager`
- Relazione: `media`
- Relazione Inversa: `model`

## Azioni della Tabella
Le azioni sono implementate seguendo le convenzioni documentate in `filament_table_actions.md`:
- Chiavi in snake_case
- Tipizzazione stretta
- Documentazione PHPDoc completa

## Collegamenti
- [Convenzioni Table Actions](../filament_table_actions.md)
- [Documentazione Media Module](../module_media.md)

## Note di Manutenzione
- Mantenere la coerenza con le convenzioni di naming
- Assicurarsi che tutte le azioni abbiano chiavi stringa

## MediaRelationManager

_Fonte: `resources/media-relation-manager.md`_

# MediaRelationManager

Il MediaRelationManager è un componente Filament che gestisce le relazioni media seguendo le convenzioni Laraxot.

## Caratteristiche principali

- Gestione delle relazioni media
- Supporto per azioni personalizzate
- Integrazione con il sistema di risorse Filament
- Estensione di XotBaseRelationManager

## Configurazione

### Relazioni
```php
protected static string $relationship = 'media';
protected static ?string $inverseRelationship = 'model';
```

#### Azioni disponibili

##### Header della tabella
- `AddAttachmentAction`: Permette di aggiungere nuovi allegati

#### Integrazione

##### Traits utilizzati
- `NavigationLabelTrait`: Per la gestione delle etichette di navigazione

##### Classi base


<a id="s3test-corrections-88ef44c403"></a>

## Topic s3test-corrections

Fonte `wiki/topics/s3test-corrections.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic s3test-corrections"
type: digest
status: active
qmd: "digest ceiling 100 s3test-corrections"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `s3test-corrections`).

#### Correzioni S3Test.php - Modulo Media

_Fonte: `s3test-corrections-2.md`_

### Correzioni S3Test.php - Modulo Media

#### Problemi Identificati e Risolti

##### 1. **Violazioni Architetturali Critiche**

###### Problema
- **Import diretti tra moduli**: Il file importava direttamente `Modules\Notify\Datas\EmailData` e `Modules\Notify\Emails\EmailDataEmail`
- **Accoppiamento stretto**: Il modulo Media conosceva il modulo Notify → violava il principio di disaccoppiamento

###### Soluzione Implementata
- **Rimossi gli import diretti** tra moduli
- **Eliminata la dipendenza** dal modulo Notify
- **Semplificata la logica email**: Rimossa la creazione di oggetti EmailData, mantenuto solo il logging per test

```php
// ❌ PRIMA (violazione architetturale)
use Modules\Notify\Datas\EmailData;
use Modules\Notify\Emails\EmailDataEmail;

// ✅ DOPO (architettura corretta)
// Rimossi gli import diretti tra moduli
// Logging semplificato per test
Log::info('S3 Test Email Data', [
    'attachment_path' => $filePath,
    'signed_url' => $signedUrl,
    'timestamp' => now()->toISOString(),
]);
```

#### Correzioni S3Test.php - Modulo Media

_Fonte: `s3test-corrections-conflict.md`_

### Correzioni S3Test.php - Modulo Media

#### Problemi Identificati e Risolti

##### 1. **Violazioni Architetturali Critiche**

###### Problema
- **Import diretti tra moduli**: Il file importava direttamente `Modules\Notify\Datas\EmailData` e `Modules\Notify\Emails\EmailDataEmail`
- **Accoppiamento stretto**: Il modulo Media conosceva il modulo Notify → violava il principio di disaccoppiamento

###### Soluzione Implementata
- **Rimossi gli import diretti** tra moduli
- **Eliminata la dipendenza** dal modulo Notify
- **Semplificata la logica email**: Rimossa la creazione di oggetti EmailData, mantenuto solo il logging per test

```php
// ❌ PRIMA (violazione architetturale)
use Modules\Notify\Datas\EmailData;
use Modules\Notify\Emails\EmailDataEmail;

// ✅ DOPO (architettura corretta)
// Rimossi gli import diretti tra moduli
// Logging semplificato per test
Log::info('S3 Test Email Data', [
    'attachment_path' => $filePath,
    'signed_url' => $signedUrl,
    'timestamp' => now()->toISOString(),
]);
```

#### Correzioni S3Test.php - Modulo Media

_Fonte: `s3test-corrections.md`_

### Correzioni S3Test.php - Modulo Media

#### Problemi Identificati e Risolti

##### 1. **Violazioni Architetturali Critiche**

###### Problema
- **Import diretti tra moduli**: Il file importava direttamente `Modules\Notify\Datas\EmailData` e `Modules\Notify\Emails\EmailDataEmail`
- **Accoppiamento stretto**: Il modulo Media conosceva il modulo Notify → violava il principio di disaccoppiamento

###### Soluzione Implementata
- **Rimossi gli import diretti** tra moduli
- **Eliminata la dipendenza** dal modulo Notify
- **Semplificata la logica email**: Rimossa la creazione di oggetti EmailData, mantenuto solo il logging per test

```php
// ❌ PRIMA (violazione architetturale)
use Modules\Notify\Datas\EmailData;
use Modules\Notify\Emails\EmailDataEmail;

// ✅ DOPO (architettura corretta)
// Rimossi gli import diretti tra moduli
// Logging semplificato per test
Log::info('S3 Test Email Data', [
    'attachment_path' => $filePath,
    'signed_url' => $signedUrl,
    'timestamp' => now()->toISOString(),
]);
```


<a id="test-s3-c9b883ad51"></a>

## Topic test-s3

Fonte `wiki/topics/test-s3.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic test-s3"
type: digest
status: active
qmd: "digest ceiling 100 test-s3"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `test-s3`).

#### TestS3ConnectionAction

_Fonte: `contracts/test-s3-connection-action.md`_

### TestS3ConnectionAction

Verifica la raggiungibilità del bucket con `headBucket`. Codice: `app/Actions/Diagnostic/Aws/TestS3ConnectionAction.php:17-45`.

#### Input

- Nessuno. Usa `CreateFilesystemS3ClientAction`.

#### Output

- Successo: `status=success`, `message` fisso, `details` con `Bucket` e `Region` (dalla config).
- `AwsException`: `status=error`, `message` = solo il codice AWS (non il prefisso usato dalle altre diagnostiche), `details` con `Error` e `Solution` (da `GetAwsS3ErrorSolutionAction`).

#### Invarianti

- **TEST-S3-CONNECTION-INV-1** — Il successo dipende solo da `headBucket` riuscito.
  Test: nessuno.
- **TEST-S3-CONNECTION-INV-2** — `AwsException` diventa `status=error`; il messaggio è il solo codice (o `UnknownError`).
  Test: nessuno.

#### Effetti collaterali

- Una richiesta HEAD di sola lettura.

#### Errori

- `AwsException` convertito in array di errore.

#### Non fa

#### TestS3FileOperationsAction

_Fonte: `contracts/test-s3-file-operations-action.md`_

### TestS3FileOperationsAction

Prova su S3 un ciclo completo: scrittura di un file di test, lettura, cancellazione. Codice: `app/Actions/Diagnostic/Aws/TestS3FileOperationsAction.php:17-57`.

#### Input

- Nessuno. Il nome del file è `test-file-<timestamp>.txt`, il contenuto una stringa fissa.

#### Output

- Successo: `status=success` con `Upload`, `Download`, `Delete` sempre `OK` e il nome del file di test.
- `AwsException`: `status=error`, `message` = `S3 file operations error: <codice>`.

#### Invarianti

- **TEST-S3-FILE-OPERATIONS-INV-1** — Il successo richiede `putObject`, `getObject` e `deleteObject` senza eccezioni.
  Test: nessuno.
- **TEST-S3-FILE-OPERATIONS-INV-2** — Il contenuto letto non viene confrontato con quello scritto.
  Test: nessuno.

#### Effetti collaterali

- Scrive, legge ed elimina un oggetto nel bucket configurato. Nessun `try/finally`: se `getObject` o `deleteObject` falliscono dopo la scrittura, l'oggetto di test resta nel bucket.

#### Errori

- `AwsException` convertito in array di errore.

#### Non fa

#### TestS3PermissionsAction

_Fonte: `contracts/test-s3-permissions-action.md`_

### TestS3PermissionsAction

Verifica il permesso di listare il bucket con `listObjectsV2` (`MaxKeys=1`). Codice: `app/Actions/Diagnostic/Aws/TestS3PermissionsAction.php:17-45`.

#### Input

- Nessuno. Usa `CreateFilesystemS3ClientAction`.

#### Output

- Successo: `status=success`, `details` con `ListObjects=OK` e `Bucket`.
- `AwsException`: `status=error`, `message` = `S3 permissions error: <codice>`, `Solution` da `GetAwsS3ErrorSolutionAction`.

#### Invarianti

- **TEST-S3-PERMISSIONS-INV-1** — Il successo dipende solo da `listObjectsV2` riuscito.
  Test: nessuno.

#### Effetti collaterali

- Una richiesta di sola lettura.

#### Errori

- `AwsException` convertito in array di errore.

#### Non fa

- Non prova scrittura né cancellazione (lo fa `TestS3FileOperationsAction`).
