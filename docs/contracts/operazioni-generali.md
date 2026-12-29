---
title: "Contratti: operazioni generali — modulo Media"
type: contract-group
module: Media
owner: Media
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "Media Contratti: operazioni generali contratto invarianti"
---

# Contratti: operazioni generali

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [<operazione> — contratto comportamentale](_template.md) · `contracts/_template.md` · stato proposed
- [AttachMediaAction](#attach-media-action-1c022eebbf) · `contracts/attach-media-action.md` · stato accepted
- [GenerateTemporaryUploadPathAction](#generate-temporary-upload-path-action-e92da54941) · `contracts/generate-temporary-upload-path-action.md` · stato accepted
- [GetAttachmentsSchemaAction](#get-attachments-schema-action-697965ce45) · `contracts/get-attachments-schema-action.md` · stato accepted
- [GetCloudFrontSignedUrlAction](#get-cloud-front-signed-url-action-e85731bc8a) · `contracts/get-cloud-front-signed-url-action.md` · stato accepted
- [GetEffectiveUploadLimitAction](#get-effective-upload-limit-action-313f717670) · `contracts/get-effective-upload-limit-action.md` · stato accepted
- [GetFilesystemAdapterAction](#get-filesystem-adapter-action-36239f4402) · `contracts/get-filesystem-adapter-action.md` · stato accepted
- [GetMediaExporterAction](#get-media-exporter-action-88230c884e) · `contracts/get-media-exporter-action.md` · stato accepted
- [PathGenerator e PathGeneratorContract](#path-generator-1bc02dbf86) · `contracts/path-generator.md` · stato accepted
- [SaveAttachmentsAction](#save-attachments-action-1bd1cc06d1) · `contracts/save-attachments-action.md` · stato accepted
- [StreamVideoAction](#stream-video-action-be4d5246ae) · `contracts/stream-video-action.md` · stato accepted

<a id="attach-media-action-1c022eebbf"></a>

## AttachMediaAction

Fonte `contracts/attach-media-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — AttachMediaAction"
action: "Modules\Media\Actions\AttachMediaAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "AttachMediaAction stub vuoto nessun execute media allegato trait QueueableAction"
~~~

</details>

Classe vuota che usa solo il trait `QueueableAction`. Codice: `app/Actions/AttachMediaAction.php:12-20`.

### Input

- Nessuno: la classe non dichiara `execute()`.

### Output

- Nessuno.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| ATTACH-MEDIA-INV-1 | La classe non espone `execute()`: una chiamata diretta fallisce con `Call to undefined method`, perché il trait definisce `execute()` solo sul proxy restituito da `onQueue()`. | — (non dimostrato) |

### Effetti collaterali

- Nessuno.

### Errori

- `Error` di PHP (metodo inesistente) alla chiamata diretta di `execute()`.

### Non fa

- Non allega nulla a un modello. L'associazione reale tra file e record avviene in `SaveAttachmentsAction` (`addMedia()`).
- Nessun chiamante in `app/`, `Modules/` o `config/` (verificato con grep).
- Il docblock di file rimanda a laravel-ffmpeg, ma la classe non usa FFmpeg.

### Prove

- `ATTACH-MEDIA-INV-1`: nessun test: `tests/Unit/Actions/AttachMediaActionTest.php` istanzia la classe e verifica il trait, non l'assenza di `execute()`.


<a id="generate-temporary-upload-path-action-e92da54941"></a>

## GenerateTemporaryUploadPathAction

Fonte `contracts/generate-temporary-upload-path-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GenerateTemporaryUploadPathAction"
action: "Modules\Media\Actions\GenerateTemporaryUploadPathAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "contract GenerateTemporaryUploadPathAction media upload temporaneo percorso tmp MEDIA-PATH-INV"
~~~

</details>

Genera il percorso di storage sotto `tmp/` per originale, conversioni e immagini responsive di un `Media`. Decisione di fondo: [ADR 0001](../adr/0001-upload-temporanei-con-percorso-scopato-e-policy.md).
Codice: `app/Actions/GenerateTemporaryUploadPathAction.php:11-55`. Espone gli stessi tre metodi di [PathGenerator](#path-generator-1bc02dbf86) (`getPath()`, `getPathForConversions()`, `getPathForResponsiveImages()`) senza dichiararne `implements`.

Nessun chiamante in `app/` (`rg GenerateTemporaryUploadPathAction`): la usano solo i test (`tests/Unit/Support/TemporaryUploadPathGeneratorTest.php`, `tests/Unit/MediaFilamentAndActionsTest.php`, `tests/Unit/MediaGapCloserCoverageTest.php`).

### Input

- `Media $media`: servono solo `id` (chiave) e `uuid`.
- `string $purpose`: `original` (default), `conversion`, `responsive`; qualsiasi altro valore e' trattato come `original`.

### Output

- `string`: `tmp/<md5(uuid+id)>/<md5(id+uuid+suffisso)>`; per `original` il percorso termina con `/`, per gli altri no.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| MEDIA-PATH-INV-1 | Il percorso dipende solo da `uuid` e `id` del media, mai dal nome file fornito dal client. | — (non dimostrato) |
| MEDIA-PATH-INV-2 | Originale, conversione e responsive dello stesso media hanno tre percorsi distinti e condividono la stessa cartella base. | `MEDIA-PATH-INV-2` |
| MEDIA-PATH-INV-3 | Il percorso originale termina con `/`. | `MEDIA-PATH-INV-3` |
| MEDIA-PATH-INV-4 | Una chiave primaria intera e' accettata (`Assert::scalar`). | `MEDIA-PATH-INV-4` |

### Effetti collaterali

- Nessuno: non scrive su disco ne' su database.

### Errori

- `InvalidArgumentException` di Webmozart Assert se la chiave del media non e' scalare.

### Non fa

- Non e' un controllo di accesso e non offusca in modo sicuro: usa `md5`, voce elencata come debito `security` in `tests/Arch/debt.php`. L'accesso e' governato da `MediaPolicy` / `TemporaryUploadPolicy`.
- Non crea cartelle ne' pulisce i temporanei (la pulizia resta esplicita, come da ADR).
- Divergenza nota: `Actions/TemporaryUpload/GetTemporaryUploadPathAction.php` calcola lo stesso percorso con `Assert::string($media->getKey())`; per `Modules\Media\Models\Media` non si manifesta, perche' `casts()` (`Media.php:144`) restituisce `id` come stringa.

### Prove

- `MEDIA-PATH-INV-1`: parziale: `tests/Unit/Support/TemporaryUploadPathGeneratorTest.php` («separates two media that share the uuid but not the key») prova la dipendenza da `id`; nessun test varia il nome file per mostrare che non conta.
- `MEDIA-PATH-INV-2`: stesso file: «keeps the three paths distinct for the same media», «shares the base path across the three variants of the same media».
- `MEDIA-PATH-INV-3`: stesso file: «closes the original path with a slash».
- `MEDIA-PATH-INV-4`: stesso file: «accepts the integer primary key the model actually declares».


<a id="get-attachments-schema-action-697965ce45"></a>

## GetAttachmentsSchemaAction

Fonte `contracts/get-attachments-schema-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetAttachmentsSchemaAction"
action: "Modules\Media\Actions\GetAttachmentsSchemaAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "GetAttachmentsSchemaAction schema form FileUpload allegati mime size MediaConfigData Filament"
~~~

</details>

Costruisce un `FileUpload` Filament per ogni nome di allegato, con i limiti letti da `MediaConfigData`. Codice: `app/Actions/GetAttachmentsSchemaAction.php:14-69`.

Chiamante: `Modules/Xot/app/Filament/Resources/XotBaseResource.php:439`, che passa sempre il disco `attachments`.

### Input

- `array<array-key, string> $attachments`: nomi dei campi (uno per allegato).
- `string $disk = 'attachments'`: disco di destinazione.

### Output

- `list<FileUpload>`: un componente per allegato, nello stesso ordine.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-ATTACHMENTS-SCHEMA-INV-1 | Ogni componente e' obbligatorio, singolo (`multiple(false)`), non riordinabile, con anteprima e download, e accetta almeno uno dei tipi MIME di `MediaConfigData`. | `GET-ATTACHMENTS-SCHEMA-INV-1` |
| GET-ATTACHMENTS-SCHEMA-INV-2 | Il percorso di upload e' `temp`, la visibilita' `public`, il disco `attachments` se non indicato. | `GET-ATTACHMENTS-SCHEMA-INV-2` |
| GET-ATTACHMENTS-SCHEMA-INV-3 | Nella callback `afterStateUpdated` uno stato vuoto non viene toccato; uno stato valorizzato viene normalizzato in lista e riscritto nel campo con `Set`. | — (non dimostrato) |
| GET-ATTACHMENTS-SCHEMA-INV-4 | La dimensione massima e' `attachment_max_size_kb` di `MediaConfigData` (default 10240 KB), passata a `maxSize()` in KB. | — (non dimostrato) |

### Effetti collaterali

- Nessuno sul database. La callback scrive lo stato del form Filament, non il record.

### Errori

- `Assert::string` nella callback: lancia se il nome dell'allegato non è stringa (in pratica non accade con l'input tipizzato).

### Non fa

- Non salva né valida i file oltre le regole di `FileUpload`.
- Pur con `multiple(false)`, la callback memorizza lo stato come array.
- Limite noto: il disco `attachments` (default del parametro e valore fisso di `XotBaseResource`) non e' definito in `config/filesystems.php` ne' in `config/local/fixcity/filesystems.php` (nessuna riga `attachments`, `rg -n attachments`): finche' il tenant non lo configura, `Storage::disk('attachments')` lancia `InvalidArgumentException`.

### Prove

- `GET-ATTACHMENTS-SCHEMA-INV-1`: `tests/Unit/Actions/GetAttachmentsSchemaActionTest.php`: «has correct validation» (obbligatorio e almeno un tipo MIME atteso tra quelli accettati), «has correct multiple setting», «has correct preview setting», «has correct download setting», «has correct reorder setting».
- `GET-ATTACHMENTS-SCHEMA-INV-2`: stesso file: «has correct storage», «has correct directory», «has correct visibility».
- `GET-ATTACHMENTS-SCHEMA-INV-3`: nessun test sulla callback `afterStateUpdated`.
- `GET-ATTACHMENTS-SCHEMA-INV-4`: nessun test valido: «has correct max size» (`tests/Unit/Actions/GetAttachmentsSchemaActionTest.php`) asserisce `10 * 1024 * 1024`, ma l'Action passa 10240 e `BaseFileUpload::getMaxSize()` restituisce il valore memorizzato senza conversione (`vendor/filament/forms/src/Components/BaseFileUpload.php:636-639`): per lettura il test non puo' passare. Non eseguito (Pest vietato); correzione del test fuori da questa passata.


<a id="get-cloud-front-signed-url-action-e85731bc8a"></a>

## GetCloudFrontSignedUrlAction

Fonte `contracts/get-cloud-front-signed-url-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetCloudFrontSignedUrlAction"
action: "Modules\Media\Actions\CloudFront\GetCloudFrontSignedUrlAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "GetCloudFrontSignedUrlAction URL firmato CloudFront chiave privata scadenza minuti media"
~~~

</details>

Genera un URL CloudFront firmato per una chiave S3. Codice: `app/Actions/CloudFront/GetCloudFrontSignedUrlAction.php:11-38`.

Chiamanti (`rg GetCloudFrontSignedUrlAction`): `Filament/Tables/Columns/CloudFrontIconMediaColumn.php:57`, `Filament/Clusters/Test/Pages/S3Test.php:265`, `Actions/Diagnostic/S3/RunS3SaveTestAction.php:29`, `Actions/Diagnostic/S3/TestCloudFrontConnectionAction.php:42`.

### Input

- `string $key`: chiave dell'oggetto; gli slash iniziali sono rimossi (`ltrim`).
- `int $expiry = 30`: durata in **minuti** (moltiplicata per 60 in `GetCloudFrontSignedUrlAction.php:33`).

### Output

- `string`: URL firmato restituito da `CloudFrontClient::getSignedUrl()`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-CLOUD-FRONT-SIGNED-URL-INV-1 | L'URL è `base_url` + `/` + chiave senza slash iniziali; la scadenza è `time() + expiry * 60`. | — (non dimostrato) |
| GET-CLOUD-FRONT-SIGNED-URL-INV-2 | Configurazione letta da `CloudFrontData::make()` (namespace `services.cloudfront`: `base_url`, `key_pair_id`, chiave privata, `region`). | — (non dimostrato) |

### Effetti collaterali

- Nessuna scrittura. Crea un `CloudFrontClient` a ogni chiamata; la firma è calcolata localmente con la chiave privata.

### Errori

- Le eccezioni del SDK AWS (chiave privata non valida, configurazione mancante) si propagano; l'Action non le gestisce.

### Non fa

- Non verifica che la chiave esista nel bucket.
- Non valida `$expiry`: valori zero o negativi producono URL senza controllo.
- Il tipo di chiave privata è gestito da `CloudFrontData::getPrivateKey()`, non qui.
- Limite noto: con la config attuale `services.cloudfront` non e' definito (`grep -rIli cloudfront config Modules/*/config` senza risultati): `CloudFrontData::make()` usa `Config::array()`, che lancia `InvalidArgumentException` prima di qualunque firma.

### Prove

- `GET-CLOUD-FRONT-SIGNED-URL-INV-1`: nessuno sul comportamento; `tests/Unit/Actions/MediaActionsCoverageTest.php` verifica solo classe e metodo `execute`.
- `GET-CLOUD-FRONT-SIGNED-URL-INV-2`: nessuno.


<a id="get-effective-upload-limit-action-313f717670"></a>

## GetEffectiveUploadLimitAction

Fonte `contracts/get-effective-upload-limit-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetEffectiveUploadLimitAction"
action: "Modules\Media\Actions\Upload\GetEffectiveUploadLimitAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "GetEffectiveUploadLimitAction limite upload effettivo byte PHP upload_max_filesize Livewire max campo"
~~~

</details>

Calcola il numero massimo di byte che un upload temporaneo Livewire può davvero portare nella richiesta web. Codice: `app/Actions/Upload/GetEffectiveUploadLimitAction.php:10-61`.

Chiamanti: `Filament/Pages/SettingPage.php:30` (`maxValue` della dimensione massima degli allegati) e `Modules/Fixcity/resources/views/filament/forms/components/dc-file-upload.blade.php:25`. Perche': [ADR 0003](../adr/0003-effective-upload-limit-in-web-request.md).

### Input

- `?int $fieldMaxKb = null`: limite del campo, in kilobyte; `null` non lo applica.

### Output

- `int`: il minimo tra tre limiti in byte: 90% di `UploadedFile::getMaxFilesize()` (PHP), `livewire.temporary_file_upload.rules` (regola `max:` in kilobyte, default 12288) e il limite del campo.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-EFFECTIVE-UPLOAD-LIMIT-INV-1 | Il risultato non supera mai il limite PHP ridotto del 10% per il multipart. | `GET-EFFECTIVE-UPLOAD-LIMIT-INV-1` |
| GET-EFFECTIVE-UPLOAD-LIMIT-INV-2 | Senza regola `max:` in Livewire il default è 12288 KB. | — (non dimostrato) |
| GET-EFFECTIVE-UPLOAD-LIMIT-INV-3 | Un limite di campo piu' piccolo di quello di runtime vince (`execute(1)` = 1024 byte); uno piu' grande e' ignorato. | `GET-EFFECTIVE-UPLOAD-LIMIT-INV-3` |
| GET-EFFECTIVE-UPLOAD-LIMIT-INV-4 | La regola `max:` di `livewire.temporary_file_upload.rules` (array o stringa con `\|`) vince quando e' la piu' piccola. | `GET-EFFECTIVE-UPLOAD-LIMIT-INV-4` |

### Effetti collaterali

- Nessuno.

### Errori

- Nessuno.

### Non fa

- Non legge il limite di nginx (`client_max_body_size`): PHP non lo vede.
- Una regola `max:` con valore non numerico diventa `0` e il limite risultante è `0` (dubbio: nessun test lo copre).
- Va valutato dentro la richiesta web: la CLI può leggere un `php.ini` diverso.

### Prove

- `GET-EFFECTIVE-UPLOAD-LIMIT-INV-1`: `tests/Unit/Actions/Upload/GetEffectiveUploadLimitActionTest.php` («never promises more than the PHP runtime accepts», «keeps headroom for the multipart envelope»).
- `GET-EFFECTIVE-UPLOAD-LIMIT-INV-2`: nessuna prova esatta: «falls back to the Livewire default of 12 MB» asserisce solo `<= 12288 KB` (il limite PHP puo' essere piu' basso), quindi non dimostra il default.
- `GET-EFFECTIVE-UPLOAD-LIMIT-INV-3`: stesso file: «honours a field limit smaller than the runtime», «ignores a field limit larger than the runtime».
- `GET-EFFECTIVE-UPLOAD-LIMIT-INV-4`: stesso file: «honours the Livewire temporary upload rule» (due casi: array e stringa).


<a id="get-filesystem-adapter-action-36239f4402"></a>

## GetFilesystemAdapterAction

Fonte `contracts/get-filesystem-adapter-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetFilesystemAdapterAction"
action: "Modules\Media\Actions\Storage\GetFilesystemAdapterAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "GetFilesystemAdapterAction FilesystemAdapter disco Storage cast tipo mimeType url temporaryUrl"
~~~

</details>

Restituisce un disco come `FilesystemAdapter`, il tipo che espone `mimeType()`, `url()` e `temporaryUrl()`. Codice: `app/Actions/Storage/GetFilesystemAdapterAction.php:12-35`.

Chiamanti: `Actions/Video/ConvertVideoAction.php:45`, `Actions/Stream/StreamVideoAction.php:81`, `Console/Commands/ConvertVideoCommand.php:50`, `Filament/Clusters/Test/Pages/S3Test.php:272`.

### Input

- `string $disk`: nome del disco.

### Output

- `FilesystemAdapter`: il disco richiesto.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-FILESYSTEM-ADAPTER-INV-1 | Un disco che non è `FilesystemAdapter` lancia `RuntimeException`; un adapter valido è restituito così com'è. | — (non dimostrato) |

### Effetti collaterali

- Nessuno.

### Errori

- `RuntimeException`: «Il disco [...] non e' un FilesystemAdapter.»
- Un nome di disco non configurato fa lanciare `Storage::disk()` prima del controllo di tipo.

### Non fa

- Non crea dischi né verifica che il disco sia raggiungibile.

### Prove

- `GET-FILESYSTEM-ADAPTER-INV-1`: nessuno.


<a id="get-media-exporter-action-88230c884e"></a>

## GetMediaExporterAction

Fonte `contracts/get-media-exporter-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetMediaExporterAction"
action: "Modules\Media\Actions\Ffmpeg\GetMediaExporterAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "ResolveMediaExporterAction FFmpeg MediaExporter normalizza catena fluent eccezione RuntimeException"
~~~

</details>

Verifica che il valore prodotto da una catena fluent FFmpeg sia un `MediaExporter` e lo restituisce invariato. Codice: `app/Actions/Ffmpeg/GetMediaExporterAction.php:11-35`.

Era `ResolveMediaExporterAction`: rinominata in `Get*` dall'[ADR Xot 0016](../../../Xot/docs/adr/0016-action-names-get-not-resolve.md); gli ID `RESOLVE-*` restano invariati (ID stabili). Il vecchio file `Ffmpeg/ResolveMediaExporterAction.php` era un doppione senza chiamanti ed e' stato rimosso il 2026-12-11 (issue #320).

### Input

- `mixed $value`: risultato della catena fluent.

### Output

- `MediaExporter`: lo stesso oggetto ricevuto.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| RESOLVE-MEDIA-EXPORTER-INV-1 | Un `MediaExporter` è restituito senza modifiche (stessa istanza). | `RESOLVE-MEDIA-EXPORTER-INV-1` |
| RESOLVE-MEDIA-EXPORTER-INV-2 | Ogni altro valore lancia `RuntimeException` con il tipo ricevuto nel messaggio. | `RESOLVE-MEDIA-EXPORTER-INV-2` |

### Effetti collaterali

- Nessuno.

### Errori

- `RuntimeException`: «La catena FFmpeg deve restituire un MediaExporter; ricevuto: <tipo>.»

### Non fa

- Non esegue FFmpeg né converte il valore.

### Prove

- `RESOLVE-MEDIA-EXPORTER-INV-1`: `tests/Unit/Support/Ffmpeg/MediaExporterResolverTest.php` («returns the value unchanged when it is already a MediaExporter», `assertSame`).
- `RESOLVE-MEDIA-EXPORTER-INV-2`: stesso file: «rejects a value that is not a MediaExporter», «names the received type in the error message» (oggetto e scalare), «rejects null».


<a id="path-generator-1bc02dbf86"></a>

## PathGenerator e PathGeneratorContract

Fonte `contracts/path-generator.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Contratto — PathGenerator e PathGeneratorContract (interfacce)"
interface: "Modules\\Media\\Contracts\\PathGenerator"
module: Media
status: accepted
tags: [path, generator, contracts, interface]
created: 2026-07-14
updated: 2026-11-26
qmd: "path generator interfaccia PathGeneratorContract Spatie DefaultPathGenerator"
related: []
~~~

</details>

Interfacce in `app/Contracts/PathGenerator.php` e `app/Contracts/PathGeneratorContract.php`: tre metodi che restituiscono la cartella di un
`Modules\Media\Models\Media`. Non sono un'Action: il contratto descrive cosa promettono le interfacce e dice che oggi nessuno le usa.

### Input

- `Media $media`: l'istanza del modello Media, per `getPath()`, `getPathForConversions()`, `getPathForResponsiveImages()`.

### Output

- `string`: cartella del file originale, delle conversioni, delle immagini responsive.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PATH-GENERATOR-INV-1 | `PathGenerator` e `PathGeneratorContract` dichiarano gli stessi tre metodi con la stessa firma `(Media): string`. | — (non dimostrato) |
| PATH-GENERATOR-INV-2 | Nessuna classe del repo implementa o usa le due interfacce (da `laravel/`: `rg -n 'Media\\Contracts\\' Modules Themes --glob '*.php'` senza risultati; le sole altre occorrenze del nome sono commenti di config e titoli di test): il generatore effettivo e' `Spatie\MediaLibrary\Support\PathGenerator\DefaultPathGenerator` (`config/media-library.php:106`, `config/local/fixcity/media-library.php:99`, percorsi da `laravel/`). | — (non dimostrato) |

### Effetti collaterali

- Nessuno: sono interfacce.

### Errori

- Nessuno.

### Non fa

- Non e' implementata da `GenerateTemporaryUploadPathAction`, che espone gli stessi tre metodi senza `implements` (vedi [generate-temporary-upload-path-action](#generate-temporary-upload-path-action-e92da54941)).
- Le due interfacce sono doppioni da eliminare, non un modello per codice nuovo: chi scrive un generatore implementa quello di Spatie. Un percorso generato non deve dipendere da input dell'utente (niente path traversal).
- Una versione precedente della pagina citava `TemporaryUploadPathGenerator` e una pagina `support/temporary_upload_path_generator.md`: ne' la classe ne' la pagina esistono.

### Prove

- `PATH-GENERATOR-INV-1`, `-2`: nessun test; verifica per lettura di `app/Contracts/*.php` e con il comando `rg` indicato.

### Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Contracts/PathGenerator.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


<a id="save-attachments-action-1bd1cc06d1"></a>

## SaveAttachmentsAction

Fonte `contracts/save-attachments-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SaveAttachmentsAction"
action: "Modules\Media\Actions\SaveAttachmentsAction"
tags: [contract, action, media, allegati]
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "SaveAttachmentsAction salva allegati media library addMedia record update percorso relativo disco"
~~~

</details>

Importa in media library gli allegati caricati su un disco temporaneo e salva sul record il percorso relativo di ciascun media.
Codice: `app/Actions/SaveAttachmentsAction.php:16-78`. Il dato di ingresso tipizzato `Datas/SaveAttachmentsData.php` descrive la stessa
forma, ma l'Action prende ancora gli array paralleli.

Chiamanti in `app/`: nessuno (`rg SaveAttachmentsAction` fuori da `Modules/Media/app/Actions` e dai test non trova riscontri).

### Input

- `HasMedia $record`: un modello Eloquent con media (deve avere anche `update()`; il doppio di test e' `tests/Fixtures/MediaRecordDouble.php`).
- `array<int, string> $attachments`: nomi dei campi allegato; sono anche i nomi delle collezioni media.
- `array<string, mixed> $data`: dati del form, `campo => percorso` del file gia' caricato su `$disk`.
- `string $disk = 'attachments'`: disco di origine e di destinazione.

### Output

- `void`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| MEDIA-ATTACH-INV-1 | Un campo assente da `$data`, vuoto o il cui file non esiste sul disco e' saltato senza errori. | — (non dimostrato) |
| MEDIA-ATTACH-INV-2 | Il record si aggiorna una sola volta, alla fine, e solo se almeno un allegato e' stato salvato: valore del campo = percorso del media. | — (non dimostrato) |
| MEDIA-ATTACH-INV-3 | Il file temporaneo in `storage/framework/cache` viene cancellato anche se l'aggiunta del media fallisce (`finally`). | — (non dimostrato) |
| MEDIA-ATTACH-INV-4 | Il file di origine su `$disk` non viene cancellato. | `MEDIA-ATTACH-INV-4` |
| MEDIA-ATTACH-INV-5 | Un errore di `addMedia` risale al chiamante senza essere inghiottito. | `MEDIA-ATTACH-INV-5` |

### Effetti collaterali

Per ogni campo presente e con file esistente, nell'ordine:

1. Legge il file dal disco e lo scrive in un temporaneo (`tempnam` in `storage/framework/cache`).
2. `addMedia($tempPath)->usingFileName(basename($path))->toMediaCollection($campo, $disk)`: riga in `media` e file sul disco.
3. Cancella il temporaneo (`finally`).

Alla fine, se almeno un allegato e' stato salvato: un solo `UPDATE` del record con i percorsi dei media.

### Errori

- `UnexpectedValueException` — il valore di un campo presente in `$data` non e' una stringa (anche `null`, `SaveAttachmentsAction.php:44-46`), o il file non si legge come stringa (`:53-55`).
- Le eccezioni di Media Library (`addMedia`, collezione) risalgono al chiamante: gli allegati gia' aggiunti restano (INV-5).

### Non fa

- Non valida mime ne' dimensione (lo fanno il campo Filament e la configurazione di Media).
- Non toglie metadati Exif (vedi [StripImageMetadataAction](image.md#strip-image-metadata-action-4f53c820ec)).
- Non e' transazionale: niente rollback dei media gia' aggiunti se un allegato successivo fallisce.
- Limite noto: il disco `attachments` (default del parametro) non e' definito in `config/filesystems.php` ne' in `config/local/fixcity/filesystems.php`
  (nessuna riga `attachments`, `rg -n attachments`): finche' il tenant non lo configura, `Storage::disk('attachments')` lancia `InvalidArgumentException`.

### Prove

- `MEDIA-ATTACH-INV-1`: parziale, `tests/Unit/Actions/SaveAttachmentsActionTest.php` («skips nonexistent files») copre solo il file inesistente; non coprono campo assente ne' valore vuoto.
- `MEDIA-ATTACH-INV-2`: parziale, «handles empty attachments» e «skips nonexistent files» provano che senza allegati salvati `update` non e' chiamato; nessun test conta le chiamate a `update` nel caso positivo.
- `MEDIA-ATTACH-INV-3`: nessun test; «cleans up temp files» controlla solo che il file di origine esista ancora.
- `MEDIA-ATTACH-INV-4`: stesso file: «executes save attachments successfully», «handles multiple attachments» (verificano che i file di origine esistano ancora).
- `MEDIA-ATTACH-INV-5`: stesso file: «handles storage errors gracefully» (`toThrow(Exception::class, 'Storage error')`).
- Il vecchio debito (6 test su 7 rossi per il mock di `update()` su `HasMedia`) e' superato: i test usano `MediaRecordDouble`. Non rieseguiti in questa passata (Pest vietato).

### Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/SaveAttachmentsAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


<a id="stream-video-action-be4d5246ae"></a>

## StreamVideoAction

Fonte `contracts/stream-video-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — StreamVideoAction"
action: "Modules\Media\Actions\Stream\StreamVideoAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "StreamVideoAction streaming video HTTP range 206 416 autorizzazione owner super-admin disco path"
~~~

</details>

Invia un file video dal disco al client con supporto all'header `Range`. Codice: `app/Actions/Stream/StreamVideoAction.php:21-182`.

### Input

- `string $disk`, `string $path`: disco e percorso del file.
- `?Media $media`: se presente, il proprietario è verificato.

### Output

- `void`. Scrive header e corpo direttamente sulla risposta, poi termina il processo con `exit`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| STREAM-VIDEO-INV-1 | Un utente non autenticato riceve `401` (`abort`). | — (non dimostrato) |
| STREAM-VIDEO-INV-2 | Se `$media` è presente, `created_by` deve coincidere con l'utente (confronto `!=`) oppure l'utente deve avere `super-admin`; altrimenti `403`. | — (non dimostrato) |
| STREAM-VIDEO-INV-3 | Un file inesistente o senza MIME leggibile lancia `Exception`. | — (non dimostrato) |
| STREAM-VIDEO-INV-4 | Un intervallo non valido (unità diversa da `bytes`, `start > end`, oltre la dimensione) risponde `416` e termina. | — (non dimostrato) |

### Effetti collaterali

- Header HTTP (`Content-Type`, `Cache-Control` 30 giorni, `Expires`, `Last-Modified`, `Accept-Ranges`, `Content-Length`/`Content-Range`).
- Lettura a blocchi da 100 KiB con `echo` e `flush`, `set_time_limit(0)`.
- `fclose` e `exit`: il ciclo di risposta Laravel non viene completato.

### Errori

- `abort(401)` e `abort(403)`; `Exception` per file mancante, MIME non determinabile o stream non valido.
- `416` senza eccezione, seguito da `exit`.

### Non fa

- Se `$media` è `null` non c'è nessun controllo di proprietà: chiunque sia autenticato può leggere qualunque percorso del disco indicato.
- Anche con `$media` presente, il `$path` non viene confrontato con il percorso del media: il controllo di proprietà autorizza un percorso qualsiasi.
- Range suffisso (`bytes=-500`) non è gestito come da RFC: `explode` produce inizio `0`, quindi restituisce i primi 501 byte invece degli ultimi 500.
- Nessun chiamante in produzione (verificato con grep); il contratto descrive il codice, non un flusso attivo.

### Prove

- `STREAM-VIDEO-INV-1`: `tests/Unit/MediaGapAttackCoverageTest.php` (solo presenza della classe; nessun test del caso 401 trovato).
- `STREAM-VIDEO-INV-2`: nessuno.
- `STREAM-VIDEO-INV-3`: nessun test affidabile: «StreamVideoAction rifiuta un path inesistente sul disco» (`tests/Unit/MediaCoverage100RemainingTest.php`) non autentica nessun utente e `abort(401)` precede il controllo del file (`StreamVideoAction.php:66-68`): per lettura il messaggio atteso (il path) non compare. Non eseguito (Pest vietato in questa passata).
- `STREAM-VIDEO-INV-4`: nessuno.
