---
title: "Media · Architettura e principi"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, media, architettura]
qmd: "Media Architettura e principi"
---

# Media · Architettura e principi

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Architettura Modulo Media](#architecture-b82bfe7e81) · `architecture.md`
- [Architectural Patterns — Media Module](#patterns-25969847e2) · `patterns.md`
- [Media — perche' esiste](#purpose-bba1d8888c) · `purpose.md` · stato active

<a id="architecture-b82bfe7e81"></a>

## Architettura Modulo Media

Fonte `architecture.md`

#### Panoramica

Il modulo Media gestisce la memorizzazione, elaborazione e distribuzione di file multimediali (immagini, video, documenti, audio) all'interno dell'applicazione Laravel Laraxot.

#### Informazioni Generali

- **Namespace principale**: `Modules\Media`
- **Pacchetto Composer**: `laraxot/module_media_fila5`
- **Dipendenze principali**:
  - `php ^8.2`
  - `pbmedia/laravel-ffmpeg ^8.5` (conversione video)
  - `intervention/image *` (manipolazione immagini)
  - `Modules\Xot` (base framework)
  - `Modules\Tenant` (multi-tenancy)
  - `Modules\User` (autenticazione)

#### Struttura PSR-4

```json
{
  "autoload": {
    "psr-4": {
      "Modules\\Media\\": "app/",
      "Modules\\Media\\Database\\Factories\\": "database/factories/",
      "Modules\\Media\\Database\\Seeders\\": "database/seeders/"
    }
  },
  "autoload-dev": {
    "psr-4": {
      "Modules\\Media\\Tests\\": "tests/"
    }
  }
}
```

#### Architettura Logica

##### Directory Principali

- **`app/`** - Codice applicativo
  - `Actions/` - QueueableActions per operazioni media (immagini, video)
  - `Models/` - Modelli Eloquent (Media, MediaConvert, TemporaryUpload, etc.)
  - `Contracts/` - Interfacce e contratti
  - `Conversions/` - Generatori di conversioni (immagini, video)
  - `Datas/` - Spatie Laravel Data DTOs
  - `Enums/` - Enumerazioni (tipi media, stati conversione)
  - `Filament/` - Componenti Filament (Resources, Pages, Actions)
  - `Http/` - Controllers, middleware, requests, Livewire components
  - `Services/` - Servizi (legacy, preferire Actions)
  - `Providers/` - Service Providers

- **`database/`** - Migrazioni e factories
  - `migrations/` - Migrazioni database (XotBaseMigration)
  - `factories/` - Factories per testing

- **`resources/`** - Assets frontend
  - `views/` - Blade templates
  - `assets/` - JS/SASS

- **`lang/`** - Traduzioni (es. `lang/it/`)

- **`tests/`** - Test suite (Pest)
  - `Feature/` - Test funzionali
  - `Unit/` - Test unitari

- **`config/`** - File di configurazione

- **`docs/`** - Documentazione (canonical bridge)

#### Dipendenze dai Moduli Xot

Gerarchicamente il modulo Media dipende da:
- **Xot** (6+ utilizzi di `XotBaseMigration`, base Filament resources)
- **Tenant** (multi-tenancy)
- **User** (autenticazione)
- **UI** (componenti UI comuni)

#### Funzionalità Principali

##### Gestione File
- Upload di file multipli (drag-and-drop)
- Supporto multi-format (immagini, video, documenti, audio)
- Memorizzazione con isolamento tenant

##### Elaborazione Media
- Ottimizzazione e compressione immagini
- Conversione video (FFmpeg)
- Generazione automatica di versioni (thumbnail, preview)
- Watermark automatico

##### Streaming Video
- Streaming ottimizzato con supporto HLS/DASH
- Gestione sottotitoli

##### Integrazione CDN
- Supporto per Content Delivery Network
- URL pubblico e privato

#### Convenzioni

##### Naming
- Modelli: singolare (Media, MediaConvert, TemporaryUpload)
- Actions: `{Verb}{Noun}Action` (es. `ConvertVideoAction`)
- Namespaces: Modules\Media\{Domain}\{Component}

##### Testing
- Pest framework (no PHPUnit diretto)
- No `RefreshDatabase` - usare database dedicated `.env.testing`
- Coverage target: 80%+

#### Dependency Injection

Il modulo utilizza l'inversion of control tramite:
- Constructor injection nelle Actions
- Service Provider per binding
- Interfacce nei Contracts per loose coupling

#### Stato Corrente

- **Total file PHP**: 97
- **Classi/Interfacce**: 64
- **PHPStan Level**: 10 (strict typing)
- **Test Coverage**: In progress

#### Vedere Anche

- README.md - Documentazione di base
- index.md - Bridge indice
- /docs/ root - Standard di documentazione globali

---

<!-- Merged from architecture.md, which collided with this file on case-insensitive filesystems. -->

---
title: "Architecture: Media Module"
type: architecture
tags: [module, architecture, media, storage]
created: 2026-08-04
updated: 2026-08-04
---
### Media Module — Architecture

#### Purpose
Media module provides file handling, storage, and processing infrastructure for the Laraxot ecosystem. Manages uploads, transformations, and media metadata.

#### Core Components

**Models:**
- `Media` — Primary media model (spatie/laravel-medialibrary)
- `MediaCollections` — Collection definitions
- `MediaItem` — Extended media metadata

**Actions:**
- `UploadMediaAction` — Primary entrypoint for file uploads
- `ProcessMediaAction` — Image/video processing pipeline
- `DeleteMediaAction` — Cleanup associated files

**Filament Resources:**
- `MediaResource` — Browse and manage media library
- `CollectionResource` — Manage media collections

#### Database Schema
- `media` table: id, model_type, model_id, collection_name, name, file_name, mime_type, size, url, custom_properties

#### Design Decisions
| Decision | Rationale |
|----------|-----------|
| Spatie MediaLibrary | Battle-tested, handles transformations |
| Custom collections | Separate by media type/use case |
| Lazy loading | Optimize performance for large libraries |

#### Integration Points
**Depends On:** Xot module (BaseModel), Laravel Storage
**Depended On By:** Activity, Lang, PDF generation

#### Quality Gates
- **PHPStan L10**: Pending verification
- **Storage**: Tested with local/S3 drivers


<a id="patterns-25969847e2"></a>

## Architectural Patterns — Media Module

Fonte `patterns.md`

**Last updated:** 2026-07-28

This document describes common architectural patterns in the Media module and anti-patterns to avoid.

---

#### 1. Media Processing Pipeline Pattern

**Purpose:** Decouple upload, validation, and processing into discrete, testable steps.

**Core Idea:**
```
Input → Validation → Temporary Storage → Processing Queue → Final Storage → Attach to Model
```

**Implementation:**

```php
// Pattern: Use Actions for each step
public function handle(UploadRequest $request): void
{
    $tempPath = app(GenerateTemporaryUploadPathAction::class)->execute();
    
    $tempFile = $request->file('media')->storeAs(
        dirname($tempPath),
        basename($tempPath),
        'temporary'
    );
    
    app(SaveAttachmentsAction::class)->execute(
        model: $this->model,
        attachments: [
            new AttachmentToSaveData(
                disk: 'public',
                path: 'uploads/media',
                temporaryPath: $tempFile,
            )
        ]
    );
}
```

**Benefits:**
- Testable steps (mock storage, temporary paths)
- Reusable actions across controllers/commands
- Clear error boundaries for recovery

**Checklist:**
- [ ] Use separate Actions for upload, validation, processing
- [ ] Store temporary files with unique session identifiers
- [ ] Implement atomic attachment operations
- [ ] Log each step for debugging

---

#### 2. Video Transformation Pattern

**Purpose:** Standardize video encoding workflows with FFmpeg for consistency and performance.

**Core Idea:**
```
Input Video → FFmpeg Pipeline → Multiple Formats → Storage → Link to Model
```

**Implementation:**

```php
// Pattern: FFmpeg conversion with format chaining
public function execute(string $disk, string $inputPath, string $outputDir): void
{
    FFMpeg::fromDisk($disk)
        ->open($inputPath)
        ->export()
        ->toDisk($disk)
        ->inFormat(new X264)
        ->save("{$outputDir}/video.mp4");
    
    FFMpeg::fromDisk($disk)
        ->open($inputPath)
        ->export()
        ->toDisk($disk)
        ->inFormat(new WebM)
        ->save("{$outputDir}/video.webm");
}
```

**Why not shell_exec:**
- No manual FFmpeg command construction
- Proper error handling via EncodingException
- Built-in progress tracking hooks
- Version management via composer

**Checklist:**
- [ ] Always use FFMpeg facade, never shell_exec
- [ ] Implement format fallback chains (MP4 → WebM → fallback)
- [ ] Use QueueableAction for background encoding
- [ ] Catch EncodingException and log getCommand() + getErrorOutput()
- [ ] Store conversion metadata in MediaConvert table

---

#### 3. Image Transformation Pattern

**Purpose:** Optimize images at upload time with multiple output formats.

**Core Idea:**
```
Uploaded Image → Intervention Image → Multiple Sizes + Formats → Disk → Attach
```

**Implementation:**

```php
// Pattern: Generate variants (original, webp, thumbnail)
public function execute(string $sourcePath): array
{
    $image = Image::read("disk://public/{$sourcePath}");
    
    // Original: optimize and validate
    $image->save("disk://public/{$sourcePath}", quality: 85);
    
    // WebP variant for modern browsers
    $webpPath = str_replace('.jpg', '.webp', $sourcePath);
    $image->toWebp(quality: 80)->save("disk://public/{$webpPath}");
    
    // Thumbnail for listings
    $thumbPath = "thumbnails/" . basename($sourcePath, '.jpg') . '-thumb.jpg';
    $image->scaleDown(width: 200)->save("disk://public/{$thumbPath}", quality: 75);
    
    return [
        'original' => $sourcePath,
        'webp' => $webpPath,
        'thumbnail' => $thumbPath,
    ];
}
```

**Benefits:**
- Lazy-load WebP with jpg fallback
- Consistent thumbnail sizing
- Reduced storage with format optimization
- Progressive enhancement for older browsers

**Checklist:**
- [ ] Generate at least 3 variants (original, webp, thumb)
- [ ] Use quality: 75-85 for web delivery
- [ ] Store variant paths in media_conversions table
- [ ] Implement cache-busting strategy for CDN
- [ ] Test EXIF sanitization for security

---

#### 4. Cloud Storage Strategy Pattern

**Purpose:** Abstract cloud provider differences behind a unified disk interface.

**Core Idea:**
```
Local Upload → Validate → Sync to Cloud (S3/CloudFront) → Serve via CDN
```

**Implementation:**

```php
// Pattern: Disk-agnostic storage with fallback
$disk = config('media.default_disk', 'local');

$path = $file->storeAs(
    'uploads',
    $file->hashName(),
    disk: $disk  // config controls cloud vs local
);

// For S3: generate signed URLs for private content
if ($disk === 's3') {
    $url = Storage::disk('s3')->temporaryUrl(
        $path,
        now()->addHours(24)
    );
}
```

**Why CloudFront:**
- Lower latency globally via CDN
- Automatic compression + caching
- Cost reduction for high-volume serving
- DDoS protection at CDN edge

**Checklist:**
- [ ] Configure default disk in config/media.php
- [ ] Implement disk fallback (s3 → local → error)
- [ ] Use temporary URLs for private content
- [ ] Set CloudFront cache-control headers
- [ ] Implement S3 bucket policy validation
- [ ] Test Minio compatibility for self-hosted

---

#### 5. Cache Strategy Pattern

**Purpose:** Reduce compute cost with strategic caching of transformations.

**Core Idea:**
```
Image Request → Cache Hit → Serve → Or → Transform → Cache → Serve
```

**Implementation:**

```php
// Pattern: Cache-aware transformation
public function execute(string $path, int $width): string
{
    $cacheKey = "media:transform:{$path}:{$width}";
    
    return cache()->remember($cacheKey, hours: 24, function () use ($path, $width) {
        $image = Image::read("disk://public/{$path}");
        $transformed = $image->scaleDown(width: $width);
        
        $cachePath = "cache/{$width}/" . basename($path);
        $transformed->save("disk://public/{$cachePath}");
        
        return $cachePath;
    });
}
```

**Cache Invalidation:**
- On original image update: flush cache
- On config change: flush specific pattern
- Daily: auto-refresh stale transforms

**Checklist:**
- [ ] Cache key includes all transform parameters
- [ ] Use cache()->remember() for atomic generation
- [ ] Implement cache flush on image update
- [ ] Monitor cache hit rates in logs
- [ ] Set appropriate TTL based on usage patterns

---

#### Anti-Patterns to Avoid

##### ❌ Anti-Pattern 1: Direct shell_exec for FFmpeg

**Wrong:**
```php
$output = shell_exec("ffmpeg -i {$input} {$output}");
```

**Why it breaks:**
- No error context from EncodingException
- Security vulnerability (command injection)
- Impossible to test
- Version mismatch with composer package
- No progress tracking

**Correct:**
```php
FFMpeg::fromDisk('public')
    ->open($input)
    ->export()
    ->inFormat(new X264)
    ->save($output);
```

---

##### ❌ Anti-Pattern 2: Storing raw files without validation

**Wrong:**
```php
$path = $request->file('media')->store('uploads');
// No format check, size check, MIME validation
```

**Why it breaks:**
- Malicious uploads (executables masked as images)
- Uncontrolled storage growth
- No audit trail for compliance
- Vulnerable to XXE attacks in XML metadata

**Correct:**
```php
$request->validate([
    'media' => 'required|image|mimes:jpg,png,webp|max:10240|dimensions:min_width=100',
]);

$path = $request->file('media')->storeAs(
    'uploads',
    $this->generateSecureFileName(),
    config('media.default_disk')
);
```

---

##### ❌ Anti-Pattern 3: Synchronous processing for large files

**Wrong:**
```php
public function store(Request $request)
{
    $video = $request->file('video')->store('uploads');
    
    // Blocks request for 5+ minutes
    FFMpeg::fromDisk('public')->open($video)->export()->save(...);
    
    return response('Done');
}
```

**Why it breaks:**
- Client timeout (default 30-60s)
- User sees spinner indefinitely
- No recovery mechanism
- Locks database connections

**Correct:**
```php
public function store(Request $request)
{
    $video = $request->file('video')->store('uploads');
    
    // Queue processing in background
    ConvertVideoAction::dispatch(
        disk: 'public',
        path: $video,
        formats: ['mp4', 'webm']
    );
    
    return response()->json(['message' => 'Processing started']);
}
```

---

#### Summary Table

| Pattern | Use When | Key Files |
|---------|----------|-----------|
| **Media Processing Pipeline** | Handling file uploads | AttachMediaAction, SaveAttachmentsAction |
| **Video Transformation** | Encoding video formats | ConvertVideoAction, VideoGenerators |
| **Image Transformation** | Optimizing images | Image generators, Intervention Image |
| **Cloud Storage Strategy** | Multi-disk deployments | Storage facade, CloudFront config |
| **Cache Strategy** | High-volume image serving | Cache drivers, Redis integration |

---

**Related:** [Architecture](#architecture-b82bfe7e81) | [Troubleshooting](errori-risolti.md#troubleshooting-9f50835d85) | [Contributing](../../CONTRIBUTING.md)
---
**Related:** [Architecture](#architecture-b82bfe7e81) | [Troubleshooting](errori-risolti.md#troubleshooting-9f50835d85) | [Contributing](../../CONTRIBUTING.md)


<a id="purpose-bba1d8888c"></a>

## Media — perche' esiste

Fonte `purpose.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Media — scopo del modulo e come raggiungerlo meglio"
type: concept
status: active
created: 2026-09-02
tags: [media, purpose, allegati, conversioni, storage, public-path]
qmd: "media scopo modulo allegati conversioni temporary upload storage public html path prova documentale"
updated: 2026-09-02
issues:
  # DA CREARE — `gh` non autenticato: mai numeri inventati.
  # gh issue create --repo provtv/module_media_fila5 --title "<argomento del file>"
  - "https://github.com/provtv/module_media_fila5/issues/"
discussions:
  # DA CREARE — vedi sopra.
  - "https://github.com/provtv/module_media_fila5/discussions/"
~~~

</details>

#### Lo scopo in una frase

**Media custodisce i file che fanno da prova a una decisione, e li rende utilizzabili
nei formati che servono senza che il dominio sappia nulla di dischi e conversioni.**

#### L'evidenza

- **49 Action** per soli 124 file PHP: e' il modulo con la densita' operativa piu' alta
  del progetto dopo Xot. Coerente: manipolare file e' fatto di molte operazioni piccole.
- `Media`, `MediaConvert`, `TemporaryUpload`.
- Zero Widget: lavora sotto le altre schermate.

`TemporaryUpload` merita attenzione: un file caricato in un form non ancora salvato
esiste **prima** dell'entita' a cui apparterra'. Gestire quel limbo — e ripulirlo — e'
un problema reale che il modello rende esplicito.

#### Il vincolo che decide tutto: dove finiscono i file

In questo progetto `public_path()` e' **`public_html/`**, fratello di `laravel/`, non
`laravel/public/`. `App\Application::publicPath()` in `bootstrap/app.php` lo garantisce.

Sbagliarlo e' l'errore muto per eccellenza: i file si scrivono, i test passano, e il
**404 arriva solo dal browser in produzione**. Vale per `storage:link`, per il manifest
Vite e per ogni `asset()`. Guardia esistente:
`laravel/tests/Unit/PublicPathPointsToPublicHtmlTest.php`.

#### Come raggiungerlo **meglio**

##### 1. Gli allegati che sostengono un provvedimento non si cancellano

Un allegato che motiva un'esclusione o un'indennita' e' **prova**. La cancellazione
fisica distrugge la motivazione retroattivamente.

**Azione:** distinguere i media "di lavoro" (rigenerabili: anteprime, conversioni) dai
media "documentali" (unici). Per i secondi, solo cancellazione logica. Vale la regola
dei dati sacri.

##### 2. `TemporaryUpload` va ripulito, con una regola dichiarata

I file caricati e mai confermati si accumulano. Senza una politica, crescono per anni.

**Azione:** scadenza esplicita (es. 24 ore) e un lavoro pianificato che la applichi —
registrando quanti file ha rimosso. Una pulizia silenziosa e una pulizia non eseguita
si assomigliano troppo.

##### 3. Le conversioni vanno accodate e il fallimento deve essere visibile

`MediaConvert` genera derivati. Se una conversione fallisce, il sintomo tipico e'
un'anteprima mancante che nessuno collega alla causa.

**Azione:** conversioni via coda (modulo Job), con stato leggibile sul media. Se manca
l'anteprima si deve poter sapere **perche'**.

##### 4. Il tipo di file va verificato dal contenuto, non dall'estensione

Un modulo che accetta caricamenti da utenti e' una superficie d'attacco. L'estensione
la sceglie chi carica.

**Azione:** validazione MIME reale, dimensione massima, e nessuna esecuzione dal
percorso di caricamento. Va scritto in `docs/security.md`: e' il tipo di requisito che
si da' per scontato finche' non viene disatteso.

##### 5. 49 Action vogliono un catalogo

Come per Xot: senza un elenco con una riga di scopo, la 50esima Action sara' un
duplicato della 12esima.

#### Confini — cosa **non** appartiene a Media

- Il **significato** del file: dominio. Media sa che e' un PDF di 2 MB, non che e' una
  certificazione.
- I **permessi** su chi lo vede: User + Policy del dominio.
- L'**esecuzione asincrona**: Job.

#### Collegamenti

- `docs/wiki/memories/public-path-is-public-html.md` — il vincolo dei percorsi
- `laravel/Modules/Job/docs/purpose.md` — conversioni accodate

#### Documentazione correlata

- [Audit BMAD](documentazione-e-agenti.md#audit-47e20ca7c9)
- [ECC](file-e-conversioni.md#media-ecc-audit-cbe9c17030)
