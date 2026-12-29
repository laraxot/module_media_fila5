---
title: "Media · Architettura parte a"
type: reference
qmd: "Media Architettura parte a indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
created: 2026-12-23
updated: 2026-12-24
---

# Media · Architettura parte a

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [Media Module - File Management Architecture](#file-management-architecture-6a33d7dceb) · `file_management_architecture.md` · stato draft
- [Laravel-FFMpeg – Pattern Laraxot nel Modulo Media](#laravel-ffmpeg-patterns-laraxot-32fee61635) · `laravel-ffmpeg-patterns-laraxot.md`
- [Migration Patterns - Media Module](#migration-patterns-737c68f22d) · `migration-patterns.md`
- [Media Module Migrations](#migrations-e1c370534d) · `migrations.md` · stato draft
- [Analisi Modelli, Factory e Seeder - Modulo Media](#modelli-factory-seeder-analisi-b248e73702) · `modelli-factory-seeder-analisi.md` · stato draft
- [Analisi Modelli, Factory e Seeder - Modulo Media](#modelli-factory-seeder-analisi-c46c4fa77f) · `modelli_factory_seeder_analisi.md` · stato draft
- [Analisi Modelli, Factory e Seeder - Modulo Media](#models-factory-seeder-analysis-54cbe33bc4) · `models-factory-seeder-analysis.md`
- [NestedSet Migration Best Practices - Media Module](#nestedset-migration-best-practices-fa92d045a3) · `nestedset-migration-best-practices.md`
- [On-Demand Pattern — Module **Media**](#on-demand-pattern-1df90351a0) · `on-demand-pattern.md` · stato draft
- [Queueable Actions — Media Module Doctrine](#queueable-actions-c2ff2aa791) · `queueable-actions.md` · stato draft
- [ConvertVideoByMediaConvertAction](#convert-video-by-media-convert-convertvideobymediaconvertact-2a54f77985) · `wiki/actions/convert-video-by-media-convert-convertvideobymediaconvertaction.md`
- [ConvertVideoByMediaConvertAction](#convert-video-by-media-convert-ece9be73f2) · `wiki/actions/convert-video-by-media-convert.md` · stato superseded
- [ConvertVideoByConvertDataAction](#convert-video-convertvideobyconvertdataaction-655aa96d53) · `wiki/actions/convert-video-convertvideobyconvertdataaction.md`
- [ConvertVideoByConvertDataAction](#convert-video-1c13f8c1b1) · `wiki/actions/convert-video.md` · stato draft
- [Architecture rules (puntatore)](#architecture-rules-4d0dbdfda3) · `wiki/architecture-rules.md` · stato draft
- [no app/Support/ — business logic in QueueableAction](#no-app-support-queueable-actions-1051fd06fd) · `wiki/concepts/no-app-support-queueable-actions.md` · stato draft
- [No Services / No Support — QueueableAction only](#no-services-no-support-queueable-actions-5a3c50107f) · `wiki/concepts/no-services-no-support-queueable-actions.md`
- [TemporaryUpload: consolidated into a single create migration](#temporary-uploads-migration-consolidation-1343a0b43d) · `wiki/concepts/temporary-uploads-migration-consolidation.md` · stato draft
- [Ri-dichiarazione classe PHP con due basi _bases contemporanee](#multibase-class-redeclare-runtime-df08abade1) · `wiki/troubleshooting/multibase-class-redeclare-runtime.md`

<a id="file-management-architecture-6a33d7dceb"></a>

## Media Module - File Management Architecture

Fonte `file_management_architecture.md` · stato draft

Testo uguale o quasi a [Media Module - File Management Architecture](raccolta-architettura.md#file-management-architecture-250fc52b31). Originale: `git cat-file -p 92b119179372968ccf9c44ed181e9974b50a2932`.


<a id="laravel-ffmpeg-patterns-laraxot-32fee61635"></a>

## Laravel-FFMpeg – Pattern Laraxot nel Modulo Media

Fonte `laravel-ffmpeg-patterns-laraxot.md`

# Laravel-FFMpeg – Pattern Laraxot nel Modulo Media

Questa guida descrive come usare `protonemedia/laravel-ffmpeg` seguendo i pattern architetturali
del progetto (XotBase, QueueableAction, Spatie Data, PHPStan level 10).

---

## Pattern 1 – Action di Conversione Video

```php
<?php

declare(strict_types=1);

namespace Modules\Media\app\Actions\Video;

use FFMpeg\Format\Video\X264;
use Illuminate\Support\Facades\Log;
use ProtoneMedia\LaravelFFMpeg\Exporters\EncodingException;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;
use Spatie\QueueableAction\QueueableAction;

class ConvertVideoToH264Action
{
    use QueueableAction;

    public function execute(
        string $sourceDisk,
        string $sourcePath,
        string $destinationDisk,
        string $destinationPath,
        int $kiloBitrate = 1500,
        ?callable $onProgress = null,
    ): void {
        $format = (new X264())->setKiloBitrate($kiloBitrate);

        try {
            $export = FFMpeg::fromDisk($sourceDisk)
                ->open($sourcePath)
                ->export()
                ->toDisk($destinationDisk)
                ->inFormat($format);

            if ($onProgress !== null) {
                $export->onProgress($onProgress);
            }

            $export->save($destinationPath);
        } catch (EncodingException $e) {
            Log::error('Video conversion failed', [
                'source'  => $sourcePath,
                'command' => $e->getCommand(),
                'error'   => $e->getErrorOutput(),
            ]);

            throw $e;
        }
    }
}
```

---

## Pattern 2 – Action HLS Multi-Bitrate

```php
<?php

declare(strict_types=1);

namespace Modules\Media\app\Actions\Video;

use FFMpeg\Format\Video\X264;
use ProtoneMedia\LaravelFFMpeg\Exporters\HLSExporter;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;
use Spatie\QueueableAction\QueueableAction;

class GenerateHLSStreamAction
{
    use QueueableAction;

    /** @param array<int, int> $bitrates Bitrate in kbps per variante */
    public function execute(
        string $sourceDisk,
        string $sourcePath,
        string $destinationDisk,
        string $playlistPath,
        array $bitrates = [500, 1500, 3000],
    ): void {
        $exporter = FFMpeg::fromDisk($sourceDisk)
            ->open($sourcePath)
            ->exportForHLS()
            ->toDisk($destinationDisk)
            ->setSegmentLength(10)
            ->setKeyFrameInterval(10);

        // Aggiunge ogni variante di bitrate
        $resolutions = [
            500  => [640, 360],
            1500 => [1280, 720],
            3000 => [1920, 1080],
        ];

        foreach ($bitrates as $bitrate) {
            $format = (new X264())->setKiloBitrate($bitrate);
            $res    = $resolutions[$bitrate] ?? null;

            $exporter->addFormat(
                $format,
                $res !== null
                    ? function ($media) use ($res): void {
                        $media->resize($res[0], $res[1]);
                    }
                    : null
            );
        }

        $exporter->save($playlistPath);
    }
}
```

---

## Pattern 3 – Thumbnail Extraction Action

```php
<?php

declare(strict_types=1);

namespace Modules\Media\app\Actions\Video;

use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;
use Spatie\QueueableAction\QueueableAction;

class ExtractVideoThumbnailAction
{
    use QueueableAction;

    public function execute(
        string $disk,
        string $videoPath,
        string $thumbnailPath,
        int $atSecond = 5,
    ): void {
        FFMpeg::fromDisk($disk)
            ->open($videoPath)
            ->getFrameFromSeconds($atSecond)
            ->export()
            ->toDisk($disk)
            ->save($thumbnailPath);
    }
}
```

---

## Pattern 4 – Tile/Sprite Sheet per Player

```php
<?php

declare(strict_types=1);

namespace Modules\Media\app\Actions\Video;

use ProtoneMedia\LaravelFFMpeg\Filters\TileFactory;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;
use Spatie\QueueableAction\QueueableAction;

class GenerateVideoTileAction
{
    use QueueableAction;

    public function execute(
        string $disk,
        string $videoPath,
        string $tilePath,
        string $vttPath,
    ): void {
        FFMpeg::fromDisk($disk)
            ->open($videoPath)
            ->exportTile(function (TileFactory $tile) use ($vttPath): void {
                $tile
                    ->interval(5)
                    ->scale(160, 90)
                    ->grid(10, 10)
                    ->padding(2)
                    ->quality(5)
                    ->generateVTT($vttPath);
            })
            ->toDisk($disk)
            ->save($tilePath);
    }
}
```

---

## Pattern 5 – HLS Crittografato con Chiavi Rotanti

```php
<?php

declare(strict_types=1);

namespace Modules\Media\app\Actions\Video;

use FFMpeg\Format\Video\X264;
use Illuminate\Support\Facades\Storage;
use ProtoneMedia\LaravelFFMpeg\Exporters\HLSExporter;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;
use Spatie\QueueableAction\QueueableAction;

class GenerateEncryptedHLSAction
{
    use QueueableAction;

    public function execute(
        string $sourceDisk,
        string $sourcePath,
        string $outputDisk,
        string $playlistPath,
    ): void {
        FFMpeg::fromDisk($sourceDisk)
            ->open($sourcePath)
            ->exportForHLS()
            ->addFormat((new X264())->setKiloBitrate(1500))
            ->withRotatingEncryptionKey(
                function (string $filename, string $contents) use ($outputDisk): void {
                    Storage::disk($outputDisk)->put("keys/{$filename}", $contents);
                },
                segmentsPerKey: 3,
            )
            ->toDisk($outputDisk)
            ->save($playlistPath);
    }
}
```

---

## Pattern 6 – Dynamic HLS Playlist con URL Firmate

```php
<?php

declare(strict_types=1);

namespace Modules\Media\app\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;

// Nota: in <nome progetto> usare Folio+Volt, NON controller tradizionali
// Questo è un esempio per contesti dove il controller è consentito
class HLSPlaylistController
{
    public function show(Request $request, string $path): Response
    {
        $content = FFMpeg::dynamicHLSPlaylist()
            ->fromDisk('videos')
            ->open($path)
            ->setKeyUrlResolver(
                fn (string $keyPath) => Storage::disk('keys')
                    ->temporaryUrl($keyPath, now()->addHour())
            )
            ->setMediaUrlResolver(
                fn (string $segmentPath) => Storage::disk('videos')
                    ->temporaryUrl($segmentPath, now()->addHour())
            )
            ->setPlaylistUrlResolver(
                fn (string $playlistPath) => route('hls.playlist', [
                    'path' => $playlistPath,
                ])
            );

        return response($content, 200, ['Content-Type' => 'application/x-mpegURL']);
    }
}
```

---

## Pattern 7 – Job Queueable con Progress su Cache

```php
<?php

declare(strict_types=1);

namespace Modules\Media\app\Jobs;

use FFMpeg\Format\Video\X264;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cache;
use ProtoneMedia\LaravelFFMpeg\Exporters\EncodingException;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;

class TranscodeVideoJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public int $timeout = 3600;
    public int $tries   = 2;

    public function __construct(
        private readonly string $mediaId,
        private readonly string $disk,
        private readonly string $inputPath,
        private readonly string $outputPath,
    ) {}

    public function handle(): void
    {
        try {
            FFMpeg::fromDisk($this->disk)
                ->open($this->inputPath)
                ->export()
                ->toDisk($this->disk)
                ->inFormat((new X264())->setKiloBitrate(1500))
                ->onProgress(function (int $percentage, int $remaining, float $rate) {
                    Cache::put(
                        "media:{$this->mediaId}:progress",
                        compact('percentage', 'remaining', 'rate'),
                        ttl: 3600
                    );
                })
                ->save($this->outputPath);

            Cache::put("media:{$this->mediaId}:progress", ['percentage' => 100], 3600);
        } catch (EncodingException $e) {
            Cache::put("media:{$this->mediaId}:error", $e->getErrorOutput(), 3600);
            throw $e;
        }
    }
}
```

---

## Convenzioni obbligatorie (PHPStan Level 10)

```php
<?php

declare(strict_types=1); // SEMPRE presente

// Import corretto namespace v8+
use FFMpeg\Format\Video\X264;         // ✅
use FFMpeg\Format\Audio\Aac;          // ✅
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;              // ✅
use ProtoneMedia\LaravelFFMpeg\Exporters\EncodingException; // ✅
use ProtoneMedia\LaravelFFMpeg\Filters\TileFactory;         // ✅
use ProtoneMedia\LaravelFFMpeg\Filters\WatermarkFactory;    // ✅

// Tipizzare sempre i callable/closure con parametri espliciti
->onProgress(function (int $percentage, int $remaining, float $rate): void {
    // ...
})

// Non usare var_ senza tipo, sempre typed
$format = new X264();
$format->setKiloBitrate(1500);
```

---

## Checklist prima del commit

- [ ] `declare(strict_types=1)` presente nel file
- [ ] Namespace import corretti (v8+ non usa namespace obsoleti)
- [ ] `EncodingException` catturata e loggata con `getCommand()` + `getErrorOutput()`
- [ ] Operazioni pesanti in `QueueableAction` o `Job`, mai in controller/blade
- [ ] PHPStan livello 10 superato senza soppressioni
- [ ] Progress callback tipizzato correttamente
- [ ] `FFMpeg::cleanupTemporaryFiles()` chiamato dopo operazioni su URL remote


<a id="migration-patterns-737c68f22d"></a>

## Migration Patterns - Media Module

Fonte `migration-patterns.md`

# Migration Patterns - Media Module

## Conformità XotBaseMigration

Tutte le migrazioni del modulo Media DEVONO seguire i pattern Laraxot standard.

### ✅ Pattern Corretto

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    public function up(): void
    {
        // CREATE - solo se tabella non esiste
        $this->tableCreate(function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('file_name');
            // ... altri campi
        });

        // UPDATE - aggiunge colonne mancanti
        $this->tableUpdate(function (Blueprint $table): void {
            if (!$this->hasColumn('user_id')) {
                $table->uuid('user_id')->nullable();
            }

            $this->updateTimestamps($table, hasSoftDeletes: true);
        });
    }

    // NO metodo down() - gestito automaticamente da XotBaseMigration
};
```

### ❌ Anti-Pattern da Evitare

```php
// ❌ ERRATO - Estende Migration invece di XotBaseMigration
use Illuminate\Database\Migrations\Migration;
return new class extends Migration { ... }

// ❌ ERRATO - Implementa metodo down()
public function down(): void { ... }

// ❌ ERRATO - Usa Schema::connection() manualmente
Schema::connection('media')->table(...);

// ❌ ERRATO - Non verifica esistenza colonna
Schema::table('temporary_uploads', function (Blueprint $table) {
    $table->string('file_name'); // Può fallire se già esiste
});
```

### Gestione Connessioni Database

XotBaseMigration gestisce automaticamente le connessioni:
- Namespace `Modules\Media\Models\*` → connessione `'media'`
- Metodo `getConnection()` legge da `$this->model->getConnectionName()`
- **NON serve** specificare manualmente la connessione

### Metodi Helper Disponibili

| Metodo | Scopo |
|--------|-------|
| `tableCreate(Closure $next)` | Crea tabella solo se non esiste |
| `tableUpdate(Closure $next)` | Aggiorna tabella esistente |
| `hasColumn(string $column)` | Verifica esistenza colonna |
| `getColumnType(string $column)` | Ottiene tipo colonna |
| `updateTimestamps(Blueprint $table, bool $hasSoftDeletes)` | Aggiunge timestamp standard |

### Esempio: Aggiunta Colonne a Tabella Esistente

Per `temporary_uploads`, la migrazione corretta è:

```php
return new class extends XotBaseMigration
{
    public function up(): void
    {
        // Crea tabella se non esiste (da migrazione originale)
        $this->tableCreate(function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('session_id');
            $table->uuid('user_id')->nullable();
            $table->string('file_name');
            $table->integer('file_size')->nullable();
            $table->string('mime_type')->nullable();
            $table->string('status')->default('uploading');
        });

        // Aggiorna con nuove colonne se necessario
        $this->tableUpdate(function (Blueprint $table): void {
            // Colonne già presenti nella create, nessun aggiornamento necessario
            $this->updateTimestamps($table, hasSoftDeletes: true);
        });
    }
};
```

## Convenzione Naming Migrazioni Laraxot

### Pattern Obbligatorio

**TUTTE** le migrazioni DEVONO seguire il pattern:

```
YYYY_MM_DD_HHMMSS_create_{table_name}_table.php
```

### ✅ Esempi Corretti

```
2026_01_18_152545_create_temporary_uploads_table.php
2026_02_13_163329_create_profiles_table.php
2026_02_13_171410_create_activity_log_table.php
2026_02_13_172135_create_users_table.php
```

### ❌ Naming NON Conforme

```
❌ 2026_01_18_152545_add_columns_to_temporary_uploads_table.php  (CORRETTO: 2026_01_18_152545_create_temporary_uploads_table.php)
❌ 2026_02_13_163329_change_profiles_id_to_uuid.php              (già corretto)
❌ 2026_02_13_171410_fix_causer_id_to_uuid.php                   (già corretto)
❌ 2026_02_13_172135_add_lang_column.php                         (già corretto)
```

### Motivazione

- **Coerenza**: Tutte le migrazioni seguono lo stesso pattern
- **Auto-discovery**: XotBaseMigration estrae il nome del modello dal nome file
- **Manutenibilità**: Facile identificare quale tabella viene gestita
- **DRY**: Una sola convenzione per tutti i tipi di modifica

### Nota Importante

Anche le migrazioni che **modificano** tabelle esistenti devono usare `create_`:
- La logica di creazione va in `tableCreate()`
- La logica di modifica va in `tableUpdate()`
- Il nome file rimane sempre `create_{table_name}_table.php`

## Collegamenti

- [Xot Migration Philosophy](../../Xot/docs/migration-philosophy.md)
- [Xot Migration Base Rules](../../Xot/docs/database/migration-base-rules.md)
- [Root Migration Rules](../../../.windsurf/rules/migration-complete-rules.md)

*Ultimo aggiornamento: 2026-02-26*


<a id="migrations-e1c370534d"></a>

## Media Module Migrations

Fonte `migrations.md` · stato draft

#### Overview

The Media module manages file storage, conversion, and temporary uploads. All migrations follow the `XotBaseMigration` pattern with explicit model-to-migration parity.

#### Models and Migrations Parity

| Model | Migration File | Status | Purpose |
|-------|----------------|--------|---------|
| `Media` | `2022_01_01_000011_create_medias_table.php` | ✅ Active | Media file metadata and Spatie integration |
| `MediaConvert` | `2022_01_01_000000_create_media_converts_table.php` | ✅ Active | Conversion jobs and optimization metadata |
| `TemporaryUpload` | `2023_01_01_000000_create_temporary_uploads_table.php` | ✅ Active | Session-based temporary file uploads |

**Parity**: 3 models, 3 migrations (100% coverage).

#### Migration Pattern: XotBaseMigration

All migrations in this module extend `XotBaseMigration` with an explicit `$model_class` property:

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Media\Models\ModelName;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    protected ?string $model_class = ModelName::class;

    public function up(): void
    {
        // Create table
        $this->tableCreate(function (Blueprint $table): void {
            $table->id(); // or $table->uuid('id')->primary();
            $table->string('name');
        });

        // Add audit columns (created_at, updated_at, created_by, updated_by, deleted_at, deleted_by)
        $this->tableUpdate(function (Blueprint $table): void {
            $this->updateTimestamps($table, $softDeletes = false);
        });
    }
};
```

#### Key Methods

| Method | Purpose |
|--------|---------|
| `$this->tableCreate($closure)` | Create table (idempotent, derives table name + connection from model) |
| `$this->tableUpdate($closure)` | Modify table (safe for retry, checks column existence before adding) |
| `$this->hasColumn($name)` | Check if column exists (use before adding) |
| `$this->updateTimestamps($table, $softDeletes = false)` | Add audit columns: `created_at`, `updated_at`, `created_by`, `updated_by`, `deleted_at` (if soft deletes), `deleted_by` |
| `$this->getTable()` | Get table name (derived from model) |
| `$this->getConn()` | Get connection (derived from model) |

#### Migration Lifecycle

##### Adding a New Model

1. **Create model** in `app/Models/ModelName.php` extending `BaseModel` or `SpatieMedia`
2. **Create migration** with naming: `YYYY_MM_DD_HHMMSS_create_<table>_table.php`
3. **Set model class**: `protected ?string $model_class = ModelName::class;`
4. **Define schema** in `tableCreate()` closure
5. **Add audit columns** via `tableUpdate()` + `$this->updateTimestamps()`
6. **Verify**:
   ```bash
   phpstan analyse Modules/Media/database/migrations/ --level=10
   tools/phpmd.sh Modules/Media/database/migrations/
   ```
7. **Run migration**: `php artisan migrate`

##### Modifying Existing Schema

For adding/altering columns after initial creation:

```php
$this->tableUpdate(function (Blueprint $table): void {
    if (! $this->hasColumn('new_column')) {
        $table->string('new_column')->nullable();
    }
    
    if ($this->hasColumn('old_column')) {
        $table->dropColumn('old_column');
    }
});
```

Always use `$this->hasColumn()` to ensure idempotency.

#### Quality Checklist

Before committing a migration:

- [ ] Extends `XotBaseMigration` (not `Migration`)
- [ ] Has `protected ?string $model_class = ModelClass::class;`
- [ ] Uses `$this->tableCreate()` for creating tables
- [ ] Uses `$this->tableUpdate()` for modifying tables
- [ ] Column existence checks with `$this->hasColumn()` where needed
- [ ] Audit columns added via `$this->updateTimestamps()`
- [ ] No hard-coded table names or connection strings
- [ ] File naming: `YYYY_MM_DD_HHMMSS_create_<table>_table.php`
- [ ] PHPStan L10: `phpstan analyse Modules/Media/database/migrations/ --level=10`
- [ ] PHPMD: `tools/phpmd.sh Modules/Media/database/migrations/`

#### Common Patterns

##### Soft Deletes

If the model uses `SoftDeletes` trait:

```php
$this->tableUpdate(function (Blueprint $table): void {
    // Pass true for soft deletes
    $this->updateTimestamps($table, true); // Adds deleted_at, deleted_by
});
```

##### UUID Primary Keys

For models using UUID instead of auto-increment:

```php
$this->tableCreate(function (Blueprint $table): void {
    $table->uuid('id')->primary();
    $table->string('name');
});
```

##### Foreign Keys

```php
$this->tableCreate(function (Blueprint $table): void {
    $table->id();
    $table->foreignUuid('user_id')->constrained('users')->onDelete('cascade');
    $table->string('title');
});
```

#### References

- **XotBaseMigration class**: `laravel/Modules/Xot/app/Database/Migrations/XotBaseMigration.php`
- **Pattern documentation**: `docs/wiki/patterns/migration-xot-base-pattern.md`
- **Naming standard**: `bashscripts/ai/.agents/rules/migration-naming-standard.md`
- **Migration standard**: `bashscripts/ai/.agents/rules/migration-xot-base-standard.md`

#### Status

**Last Updated**: 2026-07-15  
**Compliance**: 100% (3/3 models have migrations)  
**PHPStan L10**: ✅ Pass


<a id="modelli-factory-seeder-analisi-b248e73702"></a>

## Analisi Modelli, Factory e Seeder - Modulo Media

Fonte `modelli-factory-seeder-analisi.md` · stato draft

#### Panoramica
Questo documento analizza tutti i modelli del modulo Media verificando la presenza di factory e seeder corrispondenti, identificando modelli non utilizzati nella business logic principale.

#### Modelli Attivi e Business Logic

##### Modelli Core Media (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Media** | ✅ MediaFactory | ✅ MediaDatabaseSeeder | Core - Gestione file multimediali |
| **MediaConvert** | ✅ MediaConvertFactory | ❌ | Core - Conversioni formato media |
| **TemporaryUpload** | ✅ TemporaryUploadFactory | ❌ | Core - Upload temporanei |

##### Modelli Base (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **BaseModel** | ❌ | ❌ | Abstract - Non necessita factory/seeder |

#### Analisi Dettagliata Modelli

##### Media - Modello Core
**Utilizzo**: Gestione completa file multimediali del sistema
**Caratteristiche**:
- **Storage Management**: Gestione file su filesystem/cloud
- **Metadata Extraction**: Estrazione metadati automatica
- **Image Processing**: Elaborazione immagini (resize, crop, filters)
- **MIME Type Detection**: Rilevamento automatico tipo file
- **Security**: Validazione e sanitizzazione file
- **Relationships**: Collegamento polimorfico con altri modelli
- **Thumbnails**: Generazione automatica anteprime
- **Versioning**: Gestione versioni multiple file

**Relazioni Business Logic**:
- **Dominio sanitario**: Documenti pazienti, referti medici, immagini profilo
---
- **SaluteOra**: Documenti pazienti, referti medici, immagini profilo
- **User**: Avatar utenti, documenti identità
- **Cms**: Immagini contenuti, allegati pagine
- **Notify**: Allegati notifiche email

##### MediaConvert - Sistema Conversioni
**Utilizzo**: Conversione automatica formati media
**Caratteristiche**:
- **Format Conversion**: Conversione tra formati (PDF, immagini, video)
- **Queue Processing**: Elaborazione asincrona via code
- **Progress Tracking**: Monitoraggio avanzamento conversioni
- **Error Handling**: Gestione errori e retry automatici
- **Quality Settings**: Configurazione qualità output
- **Batch Processing**: Conversioni multiple simultanee

**Business Logic**:
- **Medical Documents**: Conversione referti in PDF/A
- **Image Optimization**: Ottimizzazione immagini per web
- **Thumbnail Generation**: Generazione anteprime automatiche
- **Archive Processing**: Elaborazione archivi compressi

##### TemporaryUpload - Upload Temporanei
**Utilizzo**: Gestione upload temporanei prima della conferma
**Caratteristiche**:
- **Temporary Storage**: Storage temporaneo sicuro
- **Session Management**: Collegamento con sessione utente
- **Auto Cleanup**: Pulizia automatica file scaduti
- **Security Validation**: Validazione file pre-conferma
- **Progress Tracking**: Monitoraggio upload in tempo reale
- **Chunked Upload**: Support per upload file grandi

**Business Logic**:
- **Form Uploads**: Upload in form multi-step
- **Drag & Drop**: Supporto upload drag-and-drop
- **Medical Records**: Upload referti medici temporanei
- **Profile Pictures**: Upload avatar temporanei

#### Seeder Mancanti Necessari

##### Seeder Core da Creare
1. **MediaConvertSeeder** - Per configurazioni conversione standard
2. **TemporaryUploadSeeder** - Per test upload temporanei (opzionale)

##### Seeder Specializzati (Opzionali)
1. **MediaTypeSeeder** - Per tipologie media predefinite
2. **MediaConfigSeeder** - Per configurazioni processing

#### Factory Mancanti (Nessuna)
Tutti i modelli attivi hanno le factory corrispondenti.

#### Raccomandazioni

##### Azioni Immediate
1. **Creare MediaConvertSeeder**: Per configurazioni standard conversione
2. **Documentare integrazione**: Aggiornare documentazione integrazioni moduli
3. **Test coverage**: Implementare test completi per upload e conversioni
4. **Security audit**: Verificare sicurezza upload file

##### Azioni Future
1. **Cloud Integration**: Valutare integrazione storage cloud (S3, Azure)
2. **Performance Optimization**: Ottimizzare processing file grandi
3. **Monitoring**: Implementare monitoraggio conversioni e storage
4. **Backup Strategy**: Strategia backup file multimediali

#### Struttura Seeder Esistenti

##### Seeder Principali
- **MediaDatabaseSeeder** - Seeder principale del modulo

##### Dati Gestiti
- **File Types**: Configurazione tipi file supportati
- **Processing Rules**: Regole elaborazione automatica
- **Storage Paths**: Percorsi storage organizzati
- **Security Policies**: Policy sicurezza upload

#### Note Tecniche

##### Pattern Architetturali
- **Strategy Pattern**: Diverse strategie storage (local, cloud)
- **Observer Pattern**: Eventi processing file
- **Factory Pattern**: Creazione processor specifici per tipo file
- **Queue Pattern**: Processing asincrono conversioni

##### Integrazione Storage
- **Local Storage**: File system locale
- **Cloud Storage**: Supporto S3, Azure Blob, Google Cloud
- **CDN Integration**: Distribuzione contenuti via CDN
- **Backup Storage**: Storage backup automatico

##### Security Features
- **File Validation**: Validazione rigorosa file upload
- **Virus Scanning**: Integrazione antivirus (opzionale)
- **Access Control**: Controllo accesso file
- **Encryption**: Crittografia file sensibili
- **Audit Trail**: Log accessi e modifiche

##### Performance Optimization
- **Lazy Loading**: Caricamento lazy metadati
- **Caching**: Cache anteprime e metadati
- **Compression**: Compressione automatica
- **Streaming**: Streaming file grandi

##### File Processing
- **Image Processing**: 
  - Resize, crop, rotate
  - Filters e effetti
  - Format conversion
  - Quality optimization
  
- **Document Processing**:
  - PDF generation
  - Text extraction
  - Metadata extraction
  - Digital signatures

- **Video Processing** (se abilitato):
  - Format conversion
  - Thumbnail extraction
  - Quality adjustment
  - Streaming optimization

##### Validazione PHPStan
Tutti i file factory devono essere validati con PHPStan livello 9:
```bash
./vendor/bin/phpstan analyze Modules/Media/database/factories --level=9
```

#### Configurazione Tipi File Supportati

##### Immagini
- **JPEG/JPG**: Fotografie, immagini mediche
- **PNG**: Immagini con trasparenza, screenshot
- **GIF**: Animazioni semplici
- **WebP**: Formato ottimizzato web
- **SVG**: Icone e grafica vettoriale

##### Documenti
- **PDF**: Referti medici, documenti ufficiali
- **DOC/DOCX**: Documenti Microsoft Word
- **XLS/XLSX**: Fogli di calcolo
- **TXT**: File di testo semplice
- **RTF**: Rich Text Format

##### Archivi
- **ZIP**: Archivi compressi
- **RAR**: Archivi WinRAR
- **7Z**: Archivi 7-Zip

##### Limiti e Restrizioni
- **Max File Size**: 50MB per file singolo
- **Total Storage**: Limite per utente/tenant
- **Concurrent Uploads**: Massimo 5 upload simultanei
- **Virus Scanning**: Scansione automatica file

#### Collegamenti

##### Documentazione Correlata
- [Media Processing](../../media_processing.md)
- [Storage Strategy](../../storage_strategy.md)
- [Security Policy](../../security_policy.md)
- [Performance Optimization](../../performance_optimization.md)

##### Moduli Collegati
- Modulo sanitario legacy - Documenti medici
---
- [SaluteOra Module](../../../../SaluteOra/docs/modelli_factory_seeder_analisi.md) - Documenti medici
- [User Module](../../../../User/docs/wiki/reference/raccolta-strumenti.md#modelli-factory-seeder-analisi-c46c4fa77f) - Avatar e documenti utente
- [Cms Module](../../../../Cms/docs/wiki/reference/raccolta-architettura.md#modelli-factory-seeder-analisi-c46c4fa77f) - Contenuti multimediali
- [Notify Module](../../../../Notify/docs/wiki/reference/raccolta-architettura.md#modelli-factory-seeder-analisi-c46c4fa77f) - Allegati notifiche

##### Librerie e Servizi
- [Intervention Image](http://image.intervention.io/) - Image processing
- [Spatie Media Library](https://spatie.be/docs/laravel-medialibrary) - Media management
- [FFmpeg](https://ffmpeg.org/) - Video/Audio processing
- [ImageMagick](https://imagemagick.org/) - Advanced image processing

*Ultimo aggiornamento: Gennaio 2025*
*Analisi completa di 4 modelli attivi, sistema media completo*
*Supporto upload, conversioni, storage locale/cloud*


<a id="modelli-factory-seeder-analisi-c46c4fa77f"></a>

## Analisi Modelli, Factory e Seeder - Modulo Media

Fonte `modelli_factory_seeder_analisi.md` · stato draft

Testo uguale o quasi a [Analisi Modelli, Factory e Seeder - Modulo Media](#modelli-factory-seeder-analisi-b248e73702). Originale: `git cat-file -p 7615cb51befc3d3b793d61111f4e226b5dc9609f`.


<a id="models-factory-seeder-analysis-54cbe33bc4"></a>

## Analisi Modelli, Factory e Seeder - Modulo Media

Fonte `models-factory-seeder-analysis.md`

# Analisi Modelli, Factory e Seeder - Modulo Media

## Riepilogo Modelli

### Modelli Presenti
1. **Media** - Gestione media files
2. **MediaConvert** - Conversione media
3. **TemporaryUpload** - Upload temporanei

### Factory Presenti
- ✅ **MediaFactory** - Presente
- ✅ **MediaConvertFactory** - Presente
- ✅ **TemporaryUploadFactory** - Presente

### Seeder Presenti
- ✅ **MediaDatabaseSeeder** - Seeder principale del modulo

## Stato di Completezza

| Modello | Factory | Utilizzo Business Logic |
|---------|---------|------------------------|
| Media | ✅ | ✅ Alto |
| MediaConvert | ✅ | ✅ Medio |
| TemporaryUpload | ✅ | ✅ Alto |

## Analisi Utilizzo
- **Media**: CRITICO - Gestione file e immagini
- **TemporaryUpload**: CRITICO - Upload temporanei
- **MediaConvert**: UTILE - Conversione formati

## Stato Generale: ✅ COMPLETO

---


<a id="nestedset-migration-best-practices-fa92d045a3"></a>

## NestedSet Migration Best Practices - Media Module

Fonte `nestedset-migration-best-practices.md`

# NestedSet Migration Best Practices - Media Module

## Overview

Questo documento descrive le best practices per implementare migrazioni con strutture ad albero (nested sets) nel modulo Media utilizzando il pacchetto `kalnoy/laravel-nestedset`.

## Pattern per Categorie Media

```php
<?php

use Illuminate\Database\Schema\Blueprint;
use Kalnoy\Nestedset\NestedSet;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Media\Models\MediaCategory::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi categoria media
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // NestedSet per gerarchia categorie
            NestedSet::columns($table);

            // Metadati categoria
            $table->string('icon')->nullable();
            $table->string('color')->default('#6b7280');
            $table->json('metadata')->nullable();

            // Configurazioni
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);

            $table->timestamps();
        });
    }
};
```

## Pattern per Cartelle Virtuali

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Media\Models\VirtualFolder::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi cartella virtuale
            $table->string('name');
            $table->string('path')->unique();
            $table->text('description')->nullable();

            // NestedSet per gerarchia cartelle virtuali
            NestedSet::columns($table);

            // Dettagli cartella
            $table->string('disk')->default('public');
            $table->json('filters')->nullable(); // Filtri automatici
            $table->json('sorting')->nullable(); // Regole ordinamento

            // Permessi
            $table->json('permissions')->nullable();
            $table->boolean('is_public')->default(true);

            // Metadati
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }
};
```

## Pattern per Album Fotografici

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Media\Models\PhotoAlbum::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi album
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // NestedSet per gerarchia album
            NestedSet::columns($table);

            // Dettagli album
            $table->string('cover_image')->nullable();
            $table->date('date')->nullable();
            $table->string('location')->nullable();
            $table->string('event_type')->nullable(); // wedding, concert, exhibition

            // Impostazioni
            $table->boolean('is_public')->default(true);
            $table->boolean('allow_comments')->default(false);
            $table->boolean('allow_download')->default(true);
            $table->boolean('allow_sharing')->default(true);

            // Metadati
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }
};
```

## Pattern per Raccolte Tematiche

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Media\Models\MediaCollection::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi collezione
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // NestedSet per gerarchia collezioni
            NestedSet::columns($table);

            // Tema e stile
            $table->string('theme')->nullable(); // nature, urban, abstract
            $table->string('style')->nullable(); // modern, vintage, artistic

            // Layout
            $table->string('layout')->default('grid'); // grid, masonry, list, carousel
            $table->json('layout_settings')->nullable();

            // Metadati
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);

            $table->timestamps();
        });
    }
};
```

## Pattern per Struttura Asset Temi

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Media\Models\ThemeAsset::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi asset tema
            $table->string('theme_name'); // sixteen, admin, custom
            $table->string('section'); // css, js, images, fonts, icons

            // NestedSet per gerarchia asset tema
            NestedSet::columns($table);

            // Dettagli asset
            $table->string('name');
            $table->string('file_path');
            $table->string('url')->nullable();

            // Tipologia
            $table->string('type'); // css, js, image, font, icon
            $table->string('variant')->nullable(); // minified, compressed, debug
            $table->string('version')->nullable();

            // Dipendenze
            $table->json('dependencies')->nullable(); // Asset richiesti
            $table->json('load_order')->nullable(); // Ordine caricamento

            // Metadati
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }
};
```

## Integrazione con Modelli Media

```php
<?php

namespace Modules\Media\Models;

use Illuminate\Database\Eloquent\Model;
use Kalnoy\Nestedset\NodeTrait;

class MediaCategory extends Model
{
    use NodeTrait;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'color',
        'metadata',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    // Relazioni
    public function media()
    {
        return $this->hasMany(Media::class);
    }

    // Scopes specifici Media
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    // Metodi helper
    public function getAllMediaCount(): int
    {
        return $this->descendants()
            ->withCount('media')
            ->get()
            ->sum('media_count');
    }

    public function getFullSlug(): string
    {
        $slugs = $this->ancestors()->pluck('slug')->push($this->slug);
        return implode('/', $slugs->toArray());
    }
}
```

## Best Practices Specifiche per Media

### 1. Nomenclatura Coerente

- `MediaCategory`: Categorizzazione gerarchica media
- `VirtualFolder`: Cartelle virtuali con filtri
- `PhotoAlbum`: Album fotografici gerarchici
- `MediaCollection`: Raccolte tematiche organizzate
- `ThemeAsset`: Asset temi con dipendenze

### 2. Gestione Percorsi Virtuali

```php
// Percorso virtuale cartella
public function getVirtualPath(): string
{
    if ($this->isRoot()) {
        return '/';
    }

    $parentPath = $this->parent?->getVirtualPath() ?? '';
    return $parentPath === '/' ? "/{$this->name}" : "{$parentPath}/{$this->name}";
}
```

### 3. Gestione Dipendenze Asset

```php
// Risoluzione dipendenze ricorsive
public function getAllDependencies(): array
{
    $dependencies = $this->dependencies ?? [];

    foreach ($this->ancestors as $ancestor) {
        $dependencies = array_merge($dependencies, $ancestor->dependencies ?? []);
    }

    return array_unique($dependencies);
}
```

### 4. Indici per Performance Media

```php
// Indici ottimizzati per query Media
$table->index(['parent_id', 'is_active']);
$table->index('slug');
$table->index('theme_name');
$table->index(['theme_name', 'section', 'type']);
$table->index('file_path');
```

## Pattern per Media Geolocalizzati con AddressItemEnum

Integrazione con AddressItemEnum per media con posizione geografica:

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Media\Models\LocationMedia::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi media
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('type'); // photo, video, document, audio

            // Campi geografici usando AddressItemEnum::columns()
            \Modules\Geo\Enums\AddressItemEnum::columns($table, withLegacy: true);

            // Dettagli media
            $table->string('file_path');
            $table->string('thumbnail_path')->nullable();
            $table->json('exif_data')->nullable(); // Dati EXIF per foto
            $table->json('metadata')->nullable();

            // Date e orari
            $table->timestamp('taken_at')->nullable();
            $table->timestamp('uploaded_at')->nullable();

            // Metadati aggiuntivi
            $table->string('camera_make')->nullable();
            $table->string('camera_model')->nullable();
            $table->decimal('gps_accuracy', 8, 4)->nullable();

            $table->timestamps();
        });
    }
};
```

## Pattern per Raccolte Multi-lingua

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Media\Models\MultilingualCollection::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi collezione
            $table->string('name');
            $table->string('slug')->unique();

            // NestedSet per gerarchia collezioni
            NestedSet::columns($table);

            // Traduzioni
            $table->json('translations')->nullable(); // ['it' => [...], 'en' => [...]]

            // Configurazioni
            $table->string('default_language')->default('it');
            $table->json('supported_languages')->nullable();

            // Metadati
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }
};
```

## Pattern per Struttura Gallery Dinamiche

```php
<?php

return new class extends XotBaseMigration
{
    protected ?string $model_class = \Modules\Media\Models\DynamicGallery::class;

    public function up(): void
    {
        $this->tableCreate(function (Blueprint $table): void {
            $table->id();

            // Campi galleria
            $table->string('name');
            $table->string('slug')->unique();

            // NestedSet per gerarchia gallerie
            NestedSet::columns($table);

            // Configurazioni dinamiche
            $table->json('query_filters')->nullable(); // Filtri dinamici
            $table->json('display_rules')->nullable(); // Regole visualizzazione
            $table->json('layout_config')->nullable(); // Configurazione layout

            // Cache e performance
            $table->json('cache_config')->nullable();
            $table->integer('cache_ttl')->default(3600);

            // Metadati
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }
};
```

## Riferimenti

- [Documentazione principale](/docs/migration/nestedset-best-practices.md)
- [Media Module Architecture](/docs/architecture/media-module.md)
- [AddressItemEnum Integration](/docs/address-item-enum-integration.md)


<a id="on-demand-pattern-1df90351a0"></a>

## On-Demand Pattern — Module **Media**

Fonte `on-demand-pattern.md` · stato draft

**Fonte canonica**: [../../docs/wiki/rules/on-demand-pattern.md](../../../../docs/wiki/rules/on-demand-pattern.md)

#### Principio

Questo module segue il **pattern on-demand** per rules, skills, commands e memories:

- ✅ **Vivono solo nel wiki** — ../../docs/wiki/
- ✅ **Caricati on-demand** — via trigger map o `qmd search`
- ❌ **NON pre-caricati** — mai embeddare nei bootstrap files
- ❌ **Nessuna duplicazione** — wiki = sorgente di verità unica

#### Perché On-Demand?

1. **Contesto minimo** — Carico solo le regole pertinenti al task corrente
2. **Token efficient** — Nessun carico inutile all'avvio (~50K → ~2K token)
3. **Scalabile** — Aggiungere nuove rules non richiede modifiche ai bootstrap
4. **Manutenibile** — Una sola fonte di verità (wiki)

#### Come Funziona

##### Step-by-Step

\`\`\`bash
### 1. Identifico il trigger nel task
### 2. Consulto la trigger map globale
Read ../../docs/wiki/rules/00-TRIGGER_MAP.md

### 3. Carico on-demand la risorsa
Read docs/wiki/rules/<file>.md
### OPPURE
qmd search "<topic>"

### 4. Applico la regola/skill/command/memory
\`\`\`

##### Local vs Global

- **Locali** → Usa `docs/wiki/<type>/<file>.md` (module-specific)
- **Globali** → Usa `../../docs/wiki/<type>/<file>.md` (project-wide)

#### Struttura di Questo Module

\`\`\`
./laravel/Modules/Media/docs/
└── wiki/                    # Knowledge base locale
    ├── rules/index.md      # Indice rules modulo-specifiche
    ├── skills/index.md     # Indice skills modulo-specifiche
    ├── commands/index.md   # Indici commands
    └── memories/index.md   # Indice memories
\`\`\`

#### Quick Reference

| Bisogno | Azione |
|---------|--------|
| Trigger map globale | `Read ../../docs/wiki/rules/00-TRIGGER_MAP.md` |
| Pattern on-demand | `Read ../../docs/wiki/rules/on-demand-pattern.md` |
| Ricerca locale | `qmd search "topic" -c media` |
| Wiki locale | `Read ./laravel/Modules/Media/docs/wiki/index.md` |

#### Regole Critiche per Module

1. **Nessun bootstrap pesante** — Non elencare rules in AGENTS.md o CLAUDE.md
2. **Carica only what you need** — Ogni task carica max 3-5 file
3. **Mantieni la wiki aggiornata** — Dopo ogni task, aggiorna ./laravel/Modules/Media/docs/wiki/log.md
4. **Rispetta la trigger map** — Se esiste, usala; altrimenti usa qmd search

#### Riferimenti

- [Global On-Demand Pattern](../../../../docs/wiki/rules/on-demand-pattern.md)
- [LLM Wiki Operational Discipline](../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [Trigger Map](../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Module Wiki Index](../index.md)

---
*Ultimo aggiornamento: 2026-05-11 | Pattern: on-demand via QMD*


<a id="queueable-actions-c2ff2aa791"></a>

## Queueable Actions — Media Module Doctrine

Fonte `queueable-actions.md` · stato draft

> The full doctrine lives in `Modules/Xot/docs/queueable-actions.md`.
> This module follows the same rules.

#### Rules

1. Every class under `app/Actions/` is a [Spatie Laravel Queueable Action](https://github.com/spatie/laravel-queueable-action).
2. The only public entry point is `execute()`.
3. No repository pattern — no `*Repository` classes, no repository injection.
4. No inline `new ...Action` or `new ...Repository` in constructor default parameters.
5. Retire files by renaming with `.old` suffix; do not `rm` and do not create `archive/` directories.
6. YAGNI: reuse existing code, prefer stdlib/native Laravel, keep it minimal.

#### Example

```php
<?php

declare(strict_types=1);

namespace Modules\Media\Actions;

use Spatie\QueueableAction\QueueableAction;

class DoSomethingAction
{
    use QueueableAction;

    public function execute(): void
    {
        // business logic
    }
}
```

#### Calling Convention

```php
app(DoSomethingAction::class)->execute();
```

#### Streaming video

`StreamVideoAction` (`app/Actions/Stream/StreamVideoAction.php`) sostituisce il legacy `app/Services/VideoStream.php`:

```php
app(StreamVideoAction::class)->execute($disk, $path, $media);
```

HTTP range, auth su `Media` e `exit` post-stream restano nell'Action (endpoint Folio/API futuro).

#### Verification

After every change:

```bash
cd laravel
php -d memory_limit=2048M vendor/bin/phpstan analyse Modules/Media --no-progress
vendor/bin/pint Modules/Media/app/Actions
```

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
# Queueable Actions: Media Module Doctrine
~~~~~~

</details>


<a id="convert-video-by-media-convert-convertvideobymediaconvertact-2a54f77985"></a>

## ConvertVideoByMediaConvertAction

Fonte `wiki/actions/convert-video-by-media-convert-convertvideobymediaconvertaction.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ConvertVideoByMediaConvertAction"
module: "Media"
type: concept
tags: [convert, video, by, media]
created: 2026-07-14
updated: 2026-07-14
qmd: "convert video by media convert 1"
related:
  - "./webm.md"
status: superseded
superseded_by: ../../actions/convert-video-by-media-convert-convertvideobymediaconvertaction.md
~~~

</details>

Testo uguale o quasi a [ConvertVideoByMediaConvertAction](raccolta-architettura.md#convert-video-by-media-convert-9b2c4fe0bc). Originale: `git show f6c6bfbc93:laravel/Modules/Media/docs/wiki/reference/raccolta-architettura-parte-a.md`.


<a id="convert-video-by-media-convert-ece9be73f2"></a>

## ConvertVideoByMediaConvertAction

Fonte `wiki/actions/convert-video-by-media-convert.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ConvertVideoByMediaConvertAction"
module: "Media"
type: concept
tags: [convert, video, by, media]
created: 2026-07-14
updated: 2026-07-14
qmd: "convert video by media convert"
related:
  - "./webm.md"
status: superseded
superseded_by: ../../actions/convert-video-by-media-convert.md
~~~

</details>

Testo uguale o quasi a [ConvertVideoByMediaConvertAction](raccolta-architettura.md#convert-video-by-media-convert-9b2c4fe0bc). Originale: `git cat-file -p 8825f6e85e2edec18e2894269c498c88370d2fcb`.


<a id="convert-video-convertvideobyconvertdataaction-655aa96d53"></a>

## ConvertVideoByConvertDataAction

Fonte `wiki/actions/convert-video-convertvideobyconvertdataaction.md`

Testo uguale o quasi a [ConvertVideoByMediaConvertAction](raccolta-architettura.md#convert-video-by-media-convert-9b2c4fe0bc), [Topic convert-video](../argomenti/file-e-conversioni.md#convert-video-7cdb65cbbe). Originale: `git show f6c6bfbc93:laravel/Modules/Media/docs/wiki/reference/raccolta-architettura-parte-a.md`.

Righe presenti solo qui:


**Best Practices**

3. Gestire il progresso della conversione

**Esempi di Utilizzo**

```text
use Modules\Media\Actions\Video\ConvertVideoByConvertDataAction;
$action = new ConvertVideoByConvertDataAction();
$convertedPath = $action->execute($data);
```


<a id="convert-video-1c13f8c1b1"></a>

## ConvertVideoByConvertDataAction

Fonte `wiki/actions/convert-video.md` · stato draft

Testo uguale o quasi a [ConvertVideoByMediaConvertAction](raccolta-architettura.md#convert-video-by-media-convert-9b2c4fe0bc), [Topic convert-video](../argomenti/file-e-conversioni.md#convert-video-7cdb65cbbe), [ConvertVideoByConvertDataAction](#convert-video-convertvideobyconvertdataaction-655aa96d53). Originale: `git cat-file -p 30eb425e4d60aaa05c63b357860ebcb06dd0f89d`.


<a id="architecture-rules-4d0dbdfda3"></a>

## Architecture rules (puntatore)

Fonte `wiki/architecture-rules.md` · stato draft

Regole globali: [../../../../docs/wiki/rules/00-TRIGGER_MAP.md](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md).


<a id="no-app-support-queueable-actions-1051fd06fd"></a>

## no `app/Support/` — business logic in QueueableAction

Fonte `wiki/concepts/no-app-support-queueable-actions.md` · stato draft

# no `app/Support/` — business logic in QueueableAction

## Scopo

Nel modulo Media **non** esiste più `app/Support/` (verificato 2026-10-23). Le use-case stanno in `app/Actions/` e usano `Spatie\QueueableAction\QueueableAction`.

## Migrazione (2026-07-12)

| Legacy `app/Support/` | Action |
|-----------------------|--------|
| `TemporaryUploadPathGenerator` (`TemporaryUploadPathGeneratorContract`) | `GenerateTemporaryUploadPathAction` (`purpose`: `original`, `conversion`, `responsive`) |
| `Ffmpeg/MediaExporterResolver` | `Ffmpeg/ResolveMediaExporterAction` (`from()` → `execute()`) |

## Note

- Nessun consumer PHP attivo al momento della migrazione; path generator pronto per binding Spatie MediaLibrary.
- `ResolveMediaExporterAction` normalizza il ritorno della fluent API FFmpeg.
- `StreamVideoAction` resta un'Action: range headers e gestione dello stream HTTP sono parte dell'operazione invocabile e non un servizio separato.

## Collegamenti

- [queueable-action-trait-mandatory](../../../../../../docs/wiki/rules/queueable-action-trait-mandatory.md)

## Wave 2026-10-22

| Legacy | Action |
|--------|--------|
| `TemporaryUploadPathGenerator` | `GenerateTemporaryUploadPathAction` |
| `MediaExporterResolver` | `Actions/Ffmpeg/ResolveMediaExporterAction` |
| Diagnostic AWS Support/* | `Actions/Diagnostic/Aws/*Action` |

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
| `Ffmpeg/MediaExporterResolver` | `Ffmpeg/GetMediaExporterAction` (`from()` → `execute()`) |
- `GetMediaExporterAction` normalizza il ritorno della fluent API FFmpeg.
~~~~~~

</details>


<a id="no-services-no-support-queueable-actions-5a3c50107f"></a>

## No Services / No Support — QueueableAction only

Fonte `wiki/concepts/no-services-no-support-queueable-actions.md`

# Media — Services/Support vietati: solo Actions

## Regola

- **Mai** creare file in `app/Services/` o `app/Support/`
- **Sempre** `app/Actions/{Contexto}/FooAction.php`
- **Trait**: `use Spatie\QueueableAction\QueueableAction;`
- **Entrypoint**: unico metodo `execute(...)`
- **Chiamata**: `app(FooAction::class)->execute(...)`
- **Gruppi**: sottocartelle per attore/contesto

Lo streaming HTTP resta in `Actions/Stream/StreamVideoAction`: range response, headers e ciclo di vita
dello stream sono parte dell'use-case invocabile, non un servizio.

## Conversione

Vedi [no-app-support-queueable-actions.md](raccolta-architettura-parte-a.md#no-app-support-queueable-actions-1051fd06fd) per il mapping legacy → Action.


<a id="temporary-uploads-migration-consolidation-1343a0b43d"></a>

## TemporaryUpload: consolidated into a single create migration

Fonte `wiki/concepts/temporary-uploads-migration-consolidation.md` · stato draft

#### Problem found

Three migrations touched the `temporary_uploads` table:

- `2023_01_01_000000_create_temporary_uploads_table.php` — the real create migration
  (`XotBaseMigration`, `tableCreate()` + `tableUpdate()` for timestamps).
- `2026_01_18_152545_add_columns_to_temporary_uploads_table.php` — **violation**: plain
  `Illuminate\Database\Migrations\Migration`, `Schema::table()` +
  `Schema::hasColumn('temporary_uploads', ...)`, `add_` filename prefix.
- `2026_01_18_152545_create_temporary_uploads_table.php` — a duplicate leftover that
  already re-implemented the add-columns logic correctly (`XotBaseMigration`,
  `$this->hasColumn()`), but as a **second, separate** "create" file for the same
  model — itself a violation of the "one migration per model" rule.

This violates `migration-xot-base-standard.md` (no plain `Migration`, no
`Schema::hasColumn`) and `migration-naming-standard.md` (no `add_` prefix, and
column additions must live inside the model's single `create_<table>_table.php`).

#### Fix

- Merged the five columns (`user_id`, `file_name`, `file_size`, `mime_type`,
  `status`) into `2023_01_01_000000_create_temporary_uploads_table.php` as a
  **second `tableUpdate()` block**, guarded with `$this->hasColumn(...)`, placed
  between the base `tableCreate()` (id, session_id) and the existing
  `tableUpdate()` for audit timestamps.
- Columns were deliberately **not** folded directly into `tableCreate()`: since
  this migration already ran in every existing environment before these columns
  existed, `tableCreate()` is a no-op there (`XotBaseMigration::tableCreate()`
  skips if the table already exists) — the columns would never reach an
  already-migrated database. A guarded `tableUpdate()` runs in both cases: it
  creates the columns as part of table creation on fresh installs, and alters
  the existing table on installs that already ran the old migration.
- Deleted both the non-conforming `add_columns_to_temporary_uploads_table.php`
  and the duplicate `2026_01_18_152545_create_temporary_uploads_table.php` file
  — their logic now lives entirely in the one canonical create migration.
- Verified no other file referenced either deleted filename or the anonymous
  class they defined (`grep -rn "add_columns_to_temporary_uploads"` and
  `2026_01_18_152545` across `Modules/` — no hits).

#### Result

One migration per model restored: `TemporaryUpload` →
`2023_01_01_000000_create_temporary_uploads_table.php` only. See
[MIGRATIONS.md](#migrations-e1c370534d) for the module's migration parity table.

- `phpstan analyse Modules/Media` → 0 errors (174 files).
- `phpmd` on the migration file → no violations.
- `phpinsights analyse Modules/Media/database/migrations` → Code 98.8, Complexity
  100, Architecture 100, Style 97.5 (the only style flags — brace-on-own-line —
  are pre-existing across every migration in the module, not introduced here).

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
# TemporaryUpload: consolidated into a single create migration
~~~~~~

</details>


<a id="multibase-class-redeclare-runtime-df08abade1"></a>

## Ri-dichiarazione classe PHP con due basi _bases contemporanee

Fonte `wiki/troubleshooting/multibase-class-redeclare-runtime.md`

# FatalError: Cannot redeclare class (path mix `base_*_fila5`)

## Sintomo

Messaggio tipo:

`Cannot redeclare class Modules\Media\Filament\Resources\HasMediaResource\Schemas\HasMediaForm (previously declared in /var/www/_bases/base_ptvx_fila5/laravel/Modules/Media/...)`

 mentre la seconda segnatura punta a un altro albero sotto `_bases/` o a un path relativo del progetto «corrente». Spesso compare durante `@php artisan optimize` o `composer run go`.

## Causa radice

Un solo processo PHP carica **due file fisici diversi** che definiscono la **stessa classe** (`namespace` + `class` uguali). Non è tipicamente un conflitto PSR-4 nella stessa installazione Composer: Composer non può registrare due file per lo stesso FQCN nella stessa mappa.

Scenari comuni:

- `composer` o `php` eseguiti dalla **directory sbagliata** (vendor/bootstrap di un’app e sorgenti moduli di un’altra base).
- **OPcache preload** / `auto_prepend_file` in `php.ini` che include file sotto un’altra base.
- **Symlink condiviso** errato (`vendor`, `bootstrap/cache`, o intero `laravel`).
- Workers (Octane/RoadRunner/queue) riavviati senza perdere bytecode vecchio dopo aver cambiato tree.

Mitigazione opzionale in codice (`class_exists(..., false)` attorno alla dichiarazione) **non** sostituisce la correzione dell’ambiente: maschera il sintomo quando due tree restano combinati nel processo.

## Verifica rapida

1. Esegui comandi sempre da `laravel/` del progetto voluto (`pwd`).
2. `php -r 'print_r(require "vendor/composer/autoload_psr4.php");'` e verifica che `Modules\Media\` punti **solo** a `.../<questa-base>/laravel/Modules/Media/app`.
3. Controlla `php.ini` (CLI e FPM): `zend_extension=opcache`, `opcache.preload`, `auto_prepend_file`.
4. Nessun symlink che unisca `vendor` tra due `_bases`.

## Correzione

1. Da `laravel/` del progetto corretto: `php artisan optimize:clear` (eventuale `rm -f bootstrap/cache/*.php` solo se compatibile col deploy).
2. Riavvio PHP-FPM / pool che servono l’istanza dopo cambio tree (`opcache_reset` dove applicabile).
3. Allinea le due basi solo se davvero devono contenere copie parallele della stessa classe; altrimenti **non** caricare mai autoload/vendor di due app nello stesso processo.

## Riferimento codice modulo

Implementazione canonica della form nel modulo Media: [`HasMediaForm.php`](../../../app/Filament/Resources/HasMediaResource/Schemas/HasMediaForm.php).

## Vedi anche

- [Second brain discipline locale](raccolta-conoscenza.md#second-brain-local-discipline-3dfc91984d)
- Documentazione modulo [README](../../README.md)
- Wiki modulo: [context-overflow-prevention](raccolta-conoscenza.md#context-overflow-prevention-4338d12e44)
