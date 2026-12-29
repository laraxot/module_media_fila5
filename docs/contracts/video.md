---
title: "Contratti: video — modulo Media"
type: contract-group
module: Media
owner: Media
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "Media Contratti: video contratto invarianti"
---

# Contratti: video

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [ConvertVideoAction](#convert-video-action-9c396a4815) · `contracts/convert-video-action.md` · stato accepted
- [ConvertVideoByConvertDataAction](#convert-video-by-convert-data-action-be886b9349) · `contracts/convert-video-by-convert-data-action.md` · stato accepted
- [ConvertVideoByMediaConvertAction](#convert-video-by-media-convert-action-38e07e7527) · `contracts/convert-video-by-media-convert-action.md` · stato accepted
- [GetVideoDurationAction](#get-video-duration-action-bc434c84b3) · `contracts/get-video-duration-action.md` · stato accepted
- [GetVideoFrameContentAction](#get-video-frame-content-action-1bb42337b3) · `contracts/get-video-frame-content-action.md` · stato accepted
- [GetVideoScreenshotAction](#get-video-screenshot-action-8b840c56fe) · `contracts/get-video-screenshot-action.md` · stato accepted

<a id="convert-video-action-9c396a4815"></a>

## ConvertVideoAction

Fonte `contracts/convert-video-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — ConvertVideoAction"
action: "Modules\Media\Actions\Video\ConvertVideoAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "ConvertVideoAction conversione video FFmpeg X264 bitrate 1000 disco salva URL"
~~~

</details>

Converte un video su un disco in X264 a 1000 kbps e restituisce l'URL del file prodotto. Codice: `app/Actions/Video/ConvertVideoAction.php:17-47`.

### Input

- `string $disk_mp4`: disco di lettura e scrittura.
- `string $file_mp4`: video sorgente.
- `string $file_new`: percorso di destinazione sul disco.

### Output

- `string`: URL del file (`FilesystemAdapter::url()`).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CONVERT-VIDEO-INV-1 | Il formato è `X264` con bitrate fisso di 1000 kbps. | — (non dimostrato) |
| CONVERT-VIDEO-INV-2 | L'URL restituito appartiene allo stesso disco di scrittura. | — (non dimostrato) |

### Effetti collaterali

- Esegue FFmpeg in modo sincrono e scrive `$file_new` sul disco.

### Errori

- Le eccezioni di FFmpeg si propagano. `GetMediaExporterAction` lancia `RuntimeException` se la catena non restituisce un exporter.

### Non fa

- Non registra lo stato della conversione né il progresso.
- Non verifica che `$file_mp4` esista.
- `url()` può lanciare su dischi che non lo supportano.

### Prove

- `CONVERT-VIDEO-INV-1`: `tests/Unit/Actions/MediaActionsCoverageTest.php` (solo classe e metodo).
- `CONVERT-VIDEO-INV-2`: nessuno.

<a id="convert-video-by-convert-data-action-be886b9349"></a>

## ConvertVideoByConvertDataAction

Fonte `contracts/convert-video-by-convert-data-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — ConvertVideoByConvertDataAction"
action: "Modules\Media\Actions\Video\ConvertVideoByConvertDataAction"
module: Media
status: accepted
created: 2026-11-25
updated: 2026-11-26
qmd: "ConvertVideoByConvertDataAction conversione video ConvertData formato preset webm percorso"
~~~

</details>

Converte un video secondo un `ConvertData` e restituisce il nome del file prodotto. Codice: `app/Actions/Video/ConvertVideoByConvertDataAction.php:16-56`;
il formato nasce in `app/Datas/ConvertData.php:53-80`. Nessun chiamante in `app/` (`rg ConvertVideoByConvertDataAction`: solo test).

### Input

- `ConvertData $data`: usa `disk`, `file`, `codec_video`, `codec_audio`, `bitrate`, `preset` e i metodi `exists()`, `getFFMpegFormat()`, `getConvertedFilename()`.

### Output

- `string`: `ConvertData::getConvertedFilename()`, cioe' `file` con l'ultimo `.mp4` sostituito da `.webm` (percorso sul disco, non URL).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CONVERT-VIDEO-BY-CONVERT-DATA-INV-1 | Sorgente inesistente (`Storage::disk($data->disk)->exists($data->file)` falso) → `Exception('Il file non esiste')` prima di ogni elaborazione. | — (non dimostrato) |
| CONVERT-VIDEO-BY-CONVERT-DATA-INV-2 | Nome di uscita vuoto → `Exception('Il nome del file convertito non è stato specificato')`. | — (non dimostrato) |
| CONVERT-VIDEO-BY-CONVERT-DATA-INV-3 | Il formato applicato e' quello descritto da `ConvertData::getFFMpegFormat()`: WebM con codec audio, codec video e bitrate (kbps) del DTO e `-preset <ConvertData::$preset>` (non piu' un `ultrafast` fisso), passato a `inFormat()`; `save()` riceve solo il nome di uscita. | `CONVERT-VIDEO-BY-CONVERT-DATA-INV-3` |

### Effetti collaterali

1. `Storage::disk($data->disk)->exists($data->file)`.
2. FFmpeg in modo sincrono: `FFMpeg::fromDisk($data->disk)->open($data->file)->export()->inFormat($format)->save($file_new)`; scrive l'output sul disco `$data->disk`.

Nessun aggiornamento del database; la sorgente non viene cancellata.

### Errori

- `Exception` — sorgente mancante (INV-1) o nome di uscita vuoto (INV-2; dopo il controllo di esistenza e' raggiungibile solo con `file` vuoto).
- Le eccezioni di FFmpeg si propagano.

### Non fa

- Non registra progresso ne' stato (lo fa [ConvertVideoByMediaConvertAction](#convert-video-by-media-convert-action-38e07e7527) sul record `MediaConvert`).
- Limite noto: l'estensione di uscita e' sempre `webm` (`class_basename` del formato); se `file` non finisce in `.mp4`, `replaceLast` non cambia nulla e il nome di uscita coincide con quello della sorgente (`ConvertData.php:74-80`), senza alcun controllo.

### Prove

- `CONVERT-VIDEO-BY-CONVERT-DATA-INV-1`: nessun test; `tests/Unit/Actions/MediaActionsCoverageTest.php` verifica solo struttura.
- `CONVERT-VIDEO-BY-CONVERT-DATA-INV-2`: nessun test (stesso motivo).
- `CONVERT-VIDEO-BY-CONVERT-DATA-INV-3`: `tests/Unit/Actions/ConvertVideoFormatTest.php` («passa a inFormat() il formato con codec, bitrate e preset scelti»: FFMpeg simulato, controlla codec `libvpx-vp9`/`libvorbis`, 1000 kbps e `['-preset', 'veryfast']`).

<a id="convert-video-by-media-convert-action-38e07e7527"></a>

## ConvertVideoByMediaConvertAction

Fonte `contracts/convert-video-by-media-convert-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — ConvertVideoByMediaConvertAction"
action: "Modules\Media\Actions\Video\ConvertVideoByMediaConvertAction"
module: Media
status: accepted
created: 2026-11-25
updated: 2026-11-26
qmd: "ConvertVideoByMediaConvertAction conversione video MediaConvert progresso percentuale record"
~~~

</details>

Converte un video secondo `ConvertData`, aggiorna il record `MediaConvert` con il progresso e ne registra la fine con `percentage = 100`.
Codice: `app/Actions/Video/ConvertVideoByMediaConvertAction.php:18-68`.

Chiamante: `Filament/Resources/MediaConvertResource/Tables/MediaConvertsTable.php:76` (azione di tabella `convert`, accodata con `dispatch(new ActionJob(...))`).

### Input

- `ConvertData $data`: come in [ConvertVideoByConvertDataAction](#convert-video-by-convert-data-action-be886b9349).
- `MediaConvert $record`: il record da aggiornare. Il percorso di uscita e' `$record->converted_file`, un accessor calcolato da `MediaConvertMutator::getConvertedFile()`
  (`app/Models/Traits/MediaConvertMutator.php`): `<media.path>/conversions/<nome senza estensione>_<id>.<format>`, `null` se manca la relazione `media`.

### Output

- `string`: `$record->converted_file`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-1 | Ad ogni avanzamento riportato da FFmpeg (`onProgress`) il record riceve `percentage`, `remaining`, `rate` con un `update()` per tick. | — (non dimostrato) |
| CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-2 | A conversione riuscita (dopo `save()`) il record riceve un solo `update(['percentage' => 100])`: `onProgress` non scatta a 100 e la tabella `media_converts` non ha una colonna `status`. | `CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-2` |
| CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-3 | Sorgente inesistente o `converted_file` vuoto → `Exception` prima di avviare FFmpeg. | — (non dimostrato) |
| CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-4 | Il formato applicato e' `ConvertData::getFFMpegFormat()` (codec, bitrate e `-preset` da `ConvertData::$preset`), passato a `inFormat()`; `save()` riceve solo il percorso. | `CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-4` |

### Effetti collaterali

1. `Storage::disk($data->disk)->exists($data->file)`.
2. FFmpeg in modo sincrono su `FFMpeg::fromDisk($data->disk)`: per ogni tick `UPDATE media_converts SET percentage, remaining, rate`.
3. Scrive il file convertito sul disco.
4. `UPDATE media_converts SET percentage = 100`.

### Errori

- `Exception` — sorgente mancante o `converted_file` vuoto (INV-3).
- Le eccezioni di FFmpeg si propagano: il record resta all'ultimo `percentage` salvato (ne' 100 ne' un marcatore di errore).

### Non fa

- Non scrive uno stato di errore e non usa transazioni.
- `percentage = 100` e' l'unico segnale di fine; nessuna colonna `status` (colonne di progresso: `database/migrations/2022_01_01_000000_create_media_converts_table.php`).
- Limite noto, non verificato in esecuzione: la tabella costruisce `ConvertData::from(['file' => ..., 'disk' => ...])` (`MediaConvertsTable.php:69-72`) senza `format`, `codec_video`, `codec_audio`,
  `preset`, `bitrate`, che sono `string` non nullable senza default (`ConvertData.php:24-36`); nessun test copre quel percorso.

### Prove

- `CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-1`: nessun test; «passa a inFormat()…» simula `onProgress` ma non invoca mai la callback.
- `CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-2`: `tests/Unit/Actions/ConvertVideoFormatTest.php` («passa a inFormat() il formato con codec, bitrate e preset scelti»: `update` atteso una volta con `['percentage' => 100]`;
  il mock non impone l'ordine rispetto a `save()`, che si legge in `ConvertVideoByMediaConvertAction.php:60-64`).
- `CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-3`: nessun test; `MediaActionsCoverageTest` verifica solo struttura.
- `CONVERT-VIDEO-BY-MEDIA-CONVERT-INV-4`: stesso test di INV-2 (controlla bitrate 1000 e `['-preset', 'veryfast']`; i codec sono controllati dal test gemello di `ConvertVideoByConvertDataAction`, stesso `getFFMpegFormat()`).

<a id="get-video-duration-action-bc434c84b3"></a>

## GetVideoDurationAction

Fonte `contracts/get-video-duration-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetVideoDurationAction"
action: "Modules\Media\Actions\Video\GetVideoDurationAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "GetVideoDurationAction durata video secondi FFprobe disco file mancante null"
~~~

</details>

Restituisce la durata in secondi di un video sul disco. Codice: `app/Actions/Video/GetVideoDurationAction.php:14-31`.

### Input

- `string $disk`, `string $file`.

### Output

- `?int`: `null` se il file non esiste; altrimenti la durata restituita da `getDurationInSeconds()`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-VIDEO-DURATION-INV-1 | File assente → `null`, senza avviare FFmpeg. | — (non dimostrato) |

### Effetti collaterali

- Lettura del file tramite FFprobe. Nessuna scrittura.

### Errori

- Le eccezioni di FFmpeg su file corrotto si propagano.

### Non fa

- Non cachea il risultato.

### Prove

- `GET-VIDEO-DURATION-INV-1`: nessuno sul comportamento; `tests/Unit/Actions/MediaActionsCoverageTest.php` verifica solo classe e metodo.

<a id="get-video-frame-content-action-1bb42337b3"></a>

## GetVideoFrameContentAction

Fonte `contracts/get-video-frame-content-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetVideoFrameContentAction"
action: "Modules\Media\Actions\Video\GetVideoFrameContentAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "GetVideoFrameContentAction fotogramma video contenuto cache file un'ora immagine placeholder fallback"
~~~

</details>

Restituisce il contenuto binario del fotogramma a un dato secondo, in cache per un'ora. Se FFmpeg fallisce restituisce un'immagine segnaposto. Codice: `app/Actions/Video/GetVideoFrameContentAction.php:17-55`.

### Input

- `string $disk_mp4`, `string $file_mp4`: video.
- `int $time`: secondo del fotogramma.

### Output

- `?string`: contenuto binario del frame; `''` se il file non esiste; contenuto di `img/video_not_exists.jpg` (disco `public_html`) se FFmpeg fallisce.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-VIDEO-FRAME-CONTENT-INV-1 | File assente → `''` senza avviare FFmpeg. | — (non dimostrato) |
| GET-VIDEO-FRAME-CONTENT-INV-2 | Il risultato, anche il placeholder, è salvato nel store `file` per 3600 secondi con chiave `Str::slug` di disco, file e secondo. | — (non dimostrato) |

### Effetti collaterali

- Scrittura nello store di cache `file`. Esecuzione FFmpeg quando la cache è vuota.

### Errori

- Qualsiasi `Exception` di FFmpeg è catturata senza log e sostituita dal placeholder.
- Se il placeholder manca sul disco, `get()` lancia.

### Non fa

- Un errore transitorio di FFmpeg viene servito come placeholder e memorizzato per un'ora: nessun log, nessun ritento.
- Due percorsi che producono lo stesso slug (es. `a/b` e `a-b`) condividono la chiave di cache (dubbio, non verificato).

### Prove

- `GET-VIDEO-FRAME-CONTENT-INV-1`: `tests/Unit/Actions/MediaActionsCoverageTest.php` (solo classe e metodo).
- `GET-VIDEO-FRAME-CONTENT-INV-2`: nessuno.

<a id="get-video-screenshot-action-8b840c56fe"></a>

## GetVideoScreenshotAction

Fonte `contracts/get-video-screenshot-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetVideoScreenshotAction"
action: "Modules\Media\Actions\Video\GetVideoScreenshotAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "GetVideoScreenshotAction screenshot video stub backoff nessun execute non implementata"
~~~

</details>

Classe senza logica: dichiara solo la proprietà `$backoff = 3` e usa il trait `QueueableAction`. Codice: `app/Actions/Video/GetVideoScreenshotAction.php:12-27`.

### Input

- Nessuno.

### Output

- Nessuno.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-VIDEO-SCREENSHOT-INV-1 | La classe non espone `execute()`: una chiamata diretta fallisce con `Call to undefined method`. | — (non dimostrato) |

### Effetti collaterali

- Nessuno.

### Errori

- `Error` di PHP alla chiamata di `execute()`.

### Non fa

- Non genera screenshot. Nessun chiamante in `app/`, `Modules/` o `config/` (verificato con grep): è uno stub.

### Prove

- `GET-VIDEO-SCREENSHOT-INV-1`: `tests/Unit/Actions/MediaActionsCoverageTest.php` verifica solo la proprietà `backoff`.
