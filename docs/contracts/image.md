---
title: "Contratti: image — modulo Media"
type: contract-group
module: Media
owner: Media
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "Media Contratti: image contratto invarianti"
---

# Contratti: image

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [Merge](#merge-bea6d0bea8) · `contracts/merge.md` · stato accepted
- [StripImageMetadataAction](#strip-image-metadata-action-4f53c820ec) · `contracts/strip-image-metadata-action.md` · stato accepted
- [SvgExistsAction](#svg-exists-action-be7d3201b6) · `contracts/svg-exists-action.md` · stato accepted

<a id="merge-bea6d0bea8"></a>

## Merge

Fonte `contracts/merge.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — Merge"
action: "Modules\Media\Actions\Image\Merge"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "Merge immagini PNG unione verticale Intervention GD public_path copia singolo file"
~~~

</details>

Unisce più immagini in verticale in un unico file PNG. Espone due punti di ingresso: `handle()` con percorsi assoluti e `execute()` con percorsi relativi a `public_path()`. Codice: `app/Actions/Image/Merge.php:14-130`.

### Input

- `handle(string $path1, string $path2, string $outputPath)`: percorsi assoluti.
- `execute(array $filenames, string $outputFilename, ?string $baseDirectory = null)`: lista di percorsi relativi a `public_path()`, oppure a `$baseDirectory` se dato (aggiunto il 17/12/2026 per le immagini private dei grafici Quaeris, laraxot/module_quaeris_fila5#72; chi non lo passa non cambia comportamento).

### Output

- Entrambi restituiscono `bool`: `true` se il file di output esiste dopo l'operazione.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| MERGE-INV-1 | Con due immagini in `handle()`, l'altezza è la somma delle altezze e la larghezza è la massima. | — (non dimostrato) |
| MERGE-INV-2 | In `execute()` con un solo file il sorgente è copiato tale e quale; lista vuota o file mancante danno `false`. | — (non dimostrato) |
| MERGE-INV-3 | In `execute()` con più file ogni immagine è centrata orizzontalmente sulla larghezza massima. | — (non dimostrato) |

### Effetti collaterali

- Scrive il file di output (crea le cartelle con `ensureDirectoryExists`). Nessuna cancellazione dei sorgenti.
- Con file mancanti `execute()` scrive un log di errore (`logger()->error`).

### Errori

- Un sorgente non decodificabile fa propagare l'eccezione di Intervention Image (`handle()` non controlla l'esistenza dei file).

### Non fa

- Non è collegato a nessun flusso di produzione: nessun chiamante in `app/`, `Modules/` o `config/` (verificato con grep).
- Non è un `*Action` per nome, ma usa il trait `QueueableAction`.
- `execute()` accetta qualsiasi percorso relativo, incluso `..`: chi lo chiama con input esterno deve validarlo prima (dubbio, non verificato).

### Prove

- `MERGE-INV-1`: nessun test: «Image Merge con due png minimi» (`tests/Unit/MediaCoverage100RemainingTest.php`) invoca `execute()` con tre stringhe, ma la firma e' `execute(array, string)`: il `TypeError` e' inghiottito dal `catch (\Throwable)` e il test passa senza eseguire la fusione.
- `MERGE-INV-2`: nessuno esplicito per la copia.
- `MERGE-INV-3`: nessuno.

<a id="strip-image-metadata-action-4f53c820ec"></a>

## StripImageMetadataAction

Fonte `contracts/strip-image-metadata-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — StripImageMetadataAction"
action: "Modules\Media\Actions\Image\StripImageMetadataAction"
tags: [contract, action, media, privacy, exif, gps]
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "contract StripImageMetadataAction media exif gps privacy immagine MEDIA-STRIP-INV"
~~~

</details>

Riscrive l'originale JPEG o PNG di un media senza metadati (EXIF, posizione GPS, fotocamera, XMP, chunk di testo).
Codice: `app/Actions/Image/StripImageMetadataAction.php:15-57`. Perche': [ADR 0005](../adr/0005-strip-image-metadata-server-side.md);
misure e storia: [story 0024](../wiki/reference/raccolta-storie-e-requisiti.md#stories-aperte-9e9f97c4f0).

Chiamante: `Modules\Fixcity\Listeners\StripTicketPhotoMetadataListener` (registrato in
`Modules/Fixcity/app/Providers/EventServiceProvider.php:29` su `MediaHasBeenAddedEvent`; agisce solo se `model_type` e' il morph di `Ticket`).

### Input

- `Spatie\MediaLibrary\MediaCollections\Models\Media $media` gia' salvato, con il file sul suo `disk`: usa `mime_type`, `disk`, `getPathRelativeToRoot()`.

### Output

- `void`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| MEDIA-STRIP-INV-1 | Un JPEG esce senza Exif ne' GPS e con l'orientamento Exif gia' applicato ai pixel (larghezza e altezza scambiate per Orientation=6). | `MEDIA-STRIP-INV-1` |
| MEDIA-STRIP-INV-2 | Un PNG esce senza chunk `tEXt`/`iTXt` (testo, XMP), con le stesse dimensioni. | `MEDIA-STRIP-INV-2` |
| MEDIA-STRIP-INV-3 | Un mime diverso da `image/jpeg` e `image/png` (PDF, ...) resta identico byte per byte e il record non cambia. | `MEDIA-STRIP-INV-3` |
| MEDIA-STRIP-INV-4 | Dopo la riscrittura la colonna `size` del record e' la dimensione del nuovo file. | `MEDIA-STRIP-INV-4` |
| MEDIA-STRIP-INV-5 | La scelta si fa sul `mime_type` del record, non sul contenuto: un JPEG registrato come `application/octet-stream` non viene toccato. | `MEDIA-STRIP-INV-5` |

### Effetti collaterali

1. Legge l'originale dal disco del media.
2. Decodifica con Intervention Image (driver GD) e ri-codifica con `strip: true` (JPEG qualita' 90, PNG).
3. Sovrascrive il file sullo stesso percorso (`$disk->put`).
4. `UPDATE media SET size = ...` (`$media->save()`).

### Errori

- File mancante sul disco (`get()` restituisce `null`): ritorna senza fare nulla.
- Immagine non decodificabile da GD: l'eccezione di Intervention Image risale al chiamante; `StripTicketPhotoMetadataListener` non la cattura.
  In Fixcity la previene a monte `TicketForm::decodableImageRule()` (`Modules/Fixcity/app/Filament/Resources/TicketResource/Schemas/TicketForm.php:243`).

### Non fa

- Non tocca conversioni e immagini responsive gia' generate (vanno rigenerate dopo, se servono).
- Non converte formati (HEIC, WEBP restano come sono: il mime non e' gestito).
- Non conserva una copia dell'originale con i metadati: la posizione e' persa per sempre, ed e' voluto.
- JPEG ri-codificato a qualita' 90: non e' una copia lossless.

### Prove

- `MEDIA-STRIP-INV-1`..`5`: `tests/Unit/Actions/Image/StripImageMetadataActionTest.php`; `vendor/bin/pest Modules/Media/tests --group=MEDIA-STRIP-INV-1`.
  Fixture con GPS e Orientation=6 costruite byte per byte, precondizione che il GPS ci fosse prima, PNG con `tEXt`/`iTXt`, PDF intatto, caso di controllo per INV-5.

### Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Image/StripImageMetadataAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).

<a id="svg-exists-action-be7d3201b6"></a>

## SvgExistsAction

Fonte `contracts/svg-exists-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SvgExistsAction"
action: "Modules\Media\Actions\Image\SvgExistsAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "SvgExistsAction verifica icona SVG BladeUI Icons registro set GetAllIconsAction"
~~~

</details>

Dice se un nome di icona è registrato in uno dei set BladeUI Icons. Codice: `app/Actions/Image/SvgExistsAction.php:11-55`.

### Input

- `string $svgName`: nome completo, es. `heroicon-o-user`.

### Output

- `bool`: `true` se il nome è nella lista di almeno un set.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| SVG-EXISTS-INV-1 | Stringa vuota (`empty()`) restituisce `false` senza interrogare il registro. Attenzione: `empty('0')` è vero, quindi anche `'0'` restituisce `false`. | — (non dimostrato) |
| SVG-EXISTS-INV-2 | Il confronto è esatto e case-sensitive sul nome. | — (non dimostrato) |
| SVG-EXISTS-INV-3 | La struttura dei set (array con chiave `icons` iterabile) è verificata con `Assert`; una struttura diversa lancia eccezione. | — (non dimostrato) |

### Effetti collaterali

- Nessuno.

### Errori

- `Webmozart\Assert` lancia se `GetAllIconsAction` restituisce una struttura non valida.

### Non fa

- Non controlla che il file SVG esista sul disco: legge solo il registro dei nomi.
- Dipende da `Modules\UI\Actions\Icon\GetAllIconsAction` (modulo UI).
- Non ha chiamanti in `Media` o altri moduli (verificato con grep: l'omonimo in `Xot` è un'altra classe).

### Prove

- `SVG-EXISTS-INV-1`: nessuno.
- `SVG-EXISTS-INV-2`: nessuno.
- `SVG-EXISTS-INV-3`: nessuno.
