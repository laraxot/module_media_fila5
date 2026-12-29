---
title: "Contratti: temporary upload — modulo Media"
type: contract-group
module: Media
owner: Media
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "Media Contratti: temporary upload contratto invarianti"
---

# Contratti: temporary upload

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [GetTemporaryUploadConversionPathAction](#get-temporary-upload-conversion-path-action-e5a73690a9) · `contracts/get-temporary-upload-conversion-path-action.md` · stato accepted
- [GetTemporaryUploadPathAction](#get-temporary-upload-path-action-3f093784e4) · `contracts/get-temporary-upload-path-action.md` · stato accepted
- [GetTemporaryUploadResponsivePathAction](#get-temporary-upload-responsive-path-action-42725aa7a5) · `contracts/get-temporary-upload-responsive-path-action.md` · stato accepted

<a id="get-temporary-upload-conversion-path-action-e5a73690a9"></a>

## GetTemporaryUploadConversionPathAction

Fonte `contracts/get-temporary-upload-conversion-path-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetTemporaryUploadConversionPathAction"
action: "Modules\Media\Actions\TemporaryUpload\GetTemporaryUploadConversionPathAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "GetTemporaryUploadConversionPathAction percorso conversioni upload temporaneo tmp md5 chiave intera Assert"
~~~

</details>

Calcola il percorso `tmp/` delle conversioni di un upload temporaneo. Codice: `app/Actions/TemporaryUpload/GetTemporaryUploadConversionPathAction.php:11-29`.

### Input

- `Media $media`: servono `uuid` e chiave.

### Output

- `string`: `tmp/<md5(uuid+id)>/<md5(id+uuid+'conversion')>`, senza slash finale.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-TEMPORARY-UPLOAD-CONVERSION-PATH-INV-1 | Con chiave stringa il risultato è identico a `GenerateTemporaryUploadPathAction::execute($media, 'conversion')`. | — (non dimostrato) |
| GET-TEMPORARY-UPLOAD-CONVERSION-PATH-INV-2 | Se `getKey()` non e' una stringa `Assert::string` lancia (il fratello `GenerateTemporaryUploadPathAction` usa `Assert::scalar`); per `Modules\Media\Models\Media` non accade, perche' `casts()` (`Media.php:144`) restituisce `id` come stringa. | — (non dimostrato) |

### Effetti collaterali

- Nessuno.

### Errori

- `Webmozart\Assert` per chiave non stringa.

### Non fa

- Duplica il calcolo di `GenerateTemporaryUploadPathAction`; la versione corretta è quella.
- `md5` è nel debito `security` di `tests/Arch/debt.php`.

### Prove

- `GET-TEMPORARY-UPLOAD-CONVERSION-PATH-INV-1`: nessuno esplicito.
- `GET-TEMPORARY-UPLOAD-CONVERSION-PATH-INV-2`: nessuno.

<a id="get-temporary-upload-path-action-3f093784e4"></a>

## GetTemporaryUploadPathAction

Fonte `contracts/get-temporary-upload-path-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetTemporaryUploadPathAction"
action: "Modules\Media\Actions\TemporaryUpload\GetTemporaryUploadPathAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "GetTemporaryUploadPathAction percorso upload temporaneo originale tmp md5 chiave intera Assert"
~~~

</details>

Calcola il percorso `tmp/` dell'upload originale di un media. Codice: `app/Actions/TemporaryUpload/GetTemporaryUploadPathAction.php:11-29`.

### Input

- `Media $media`: servono `uuid` e la chiave primaria.

### Output

- `string`: `tmp/<md5(uuid+id)>/<md5(id+uuid+'original')>/`, con slash finale.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-TEMPORARY-UPLOAD-PATH-INV-1 | Per una chiave stringa il risultato è identico a `GenerateTemporaryUploadPathAction::execute($media, 'original')`. | — (non dimostrato) |
| GET-TEMPORARY-UPLOAD-PATH-INV-2 | Se `getKey()` non e' una stringa `Assert::string` lancia `InvalidArgumentException`; per `Modules\Media\Models\Media` non accade, perche' `casts()` (`Media.php:144`) restituisce `id` come stringa. | — (non dimostrato) |

### Effetti collaterali

- Nessuno.

### Errori

- `Webmozart\Assert` per chiave non stringa (vedi INV-2).

### Non fa

- Non crea cartelle né pulisce i temporanei.
- `md5` non è una funzione di sicurezza: l'Action è nel debito `security` di `tests/Arch/debt.php`.

### Prove

- `GET-TEMPORARY-UPLOAD-PATH-INV-1`: nessuno esplicito.
- `GET-TEMPORARY-UPLOAD-PATH-INV-2`: nessuno. Divergenza documentata in `generate-temporary-upload-path-action.md`.

<a id="get-temporary-upload-responsive-path-action-42725aa7a5"></a>

## GetTemporaryUploadResponsivePathAction

Fonte `contracts/get-temporary-upload-responsive-path-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetTemporaryUploadResponsivePathAction"
action: "Modules\Media\Actions\TemporaryUpload\GetTemporaryUploadResponsivePathAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "GetTemporaryUploadResponsivePathAction percorso immagini responsive upload temporaneo tmp md5 chiave intera Assert"
~~~

</details>

Calcola il percorso `tmp/` delle immagini responsive di un upload temporaneo. Codice: `app/Actions/TemporaryUpload/GetTemporaryUploadResponsivePathAction.php:11-29`.

### Input

- `Media $media`: servono `uuid` e chiave.

### Output

- `string`: `tmp/<md5(uuid+id)>/<md5(id+uuid+'responsive')>`, senza slash finale.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-TEMPORARY-UPLOAD-RESPONSIVE-PATH-INV-1 | Con chiave stringa il risultato è identico a `GenerateTemporaryUploadPathAction::execute($media, 'responsive')`. | — (non dimostrato) |
| GET-TEMPORARY-UPLOAD-RESPONSIVE-PATH-INV-2 | Se `getKey()` non e' una stringa `Assert::string` lancia; per `Modules\Media\Models\Media` non accade (`Media.php:144`, `id` come stringa). | — (non dimostrato) |

### Effetti collaterali

- Nessuno.

### Errori

- `Webmozart\Assert` per chiave non stringa.

### Non fa

- Duplica il calcolo di `GenerateTemporaryUploadPathAction`.
- `md5` è nel debito `security` di `tests/Arch/debt.php`.

### Prove

- `GET-TEMPORARY-UPLOAD-RESPONSIVE-PATH-INV-1`: nessuno esplicito.
- `GET-TEMPORARY-UPLOAD-RESPONSIVE-PATH-INV-2`: nessuno.
