---
title: "Contratti: subtitle — modulo Media"
type: contract-group
module: Media
owner: Media
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "Media Contratti: subtitle contratto invarianti"
---

# Contratti: subtitle

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [ConvertSrtToVttAction](#convert-srt-to-vtt-action-8570cb3c6e) · `contracts/convert-srt-to-vtt-action.md` · stato accepted
- [ExtractSubtitlePlainTextAction](#extract-subtitle-plain-text-action-3a6d6cff69) · `contracts/extract-subtitle-plain-text-action.md` · stato accepted
- [ParseSubtitleXmlAction](#parse-subtitle-xml-action-b3c161973f) · `contracts/parse-subtitle-xml-action.md` · stato accepted
- [UpdateModelSubtitleFieldAction](#update-model-subtitle-field-action-e6da04f238) · `contracts/update-model-subtitle-field-action.md` · stato accepted

<a id="convert-srt-to-vtt-action-8570cb3c6e"></a>

## ConvertSrtToVttAction

Fonte `contracts/convert-srt-to-vtt-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — ConvertSrtToVttAction"
action: "Modules\Media\Actions\Subtitle\ConvertSrtToVttAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "ConvertSrtToVttAction converte sottotitoli SRT in WebVTT virgola punto timestamp file public_path"
~~~

</details>

Converte un file SRT in WebVTT: aggiunge l'intestazione `WEBVTT` e cambia la virgola in punto nei timestamp. Codice: `app/Actions/Subtitle/ConvertSrtToVttAction.php:14-50`.

### Input

- `string $srtFile`: percorso relativo a `public_path()`.
- `string $webVttFile`: percorso di destinazione relativo a `public_path()`.

### Output

- `void`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CONVERT-SRT-TO-VTT-INV-1 | Il file di output inizia con `WEBVTT` e una riga vuota. | `CONVERT-SRT-TO-VTT-INV-1` |
| CONVERT-SRT-TO-VTT-INV-2 | La virgola è sostituita con il punto solo nella riga dei timestamp: la riga a indice 1 e ogni riga che segue una riga vuota più un'altra riga. | `CONVERT-SRT-TO-VTT-INV-2` |

### Effetti collaterali

- Sovrascrive il file di destinazione senza controllo di esistenza.

### Errori

- `Safe\fopen` lancia se il sorgente non esiste.
- `RuntimeException` se `fgets` fallisce prima della fine del file.

### Non fa

- Non valida la struttura SRT.
- L'indice 0 non è mai convertito: un file che inizia direttamente con un timestamp (senza numero di cue) non viene corretto nella prima riga (dubbio, non verificato).
- Non rimuove i numeri di cue: restano validi in WebVTT.

### Prove

- `CONVERT-SRT-TO-VTT-INV-1`: `tests/Unit/Actions/Subtitle/ConvertSrtToVttActionTest.php` («timing lines get a dot, cue text keeps its commas»: confronta l'intero file prodotto).
- `CONVERT-SRT-TO-VTT-INV-2`: stesso test: la virgola resta nel testo della cue («Ciao, mondo») e diventa punto nelle righe dei tempi.

<a id="extract-subtitle-plain-text-action-3a6d6cff69"></a>

## ExtractSubtitlePlainTextAction

Fonte `contracts/extract-subtitle-plain-text-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — ExtractSubtitlePlainTextAction"
action: "Modules\Media\Actions\Subtitle\ExtractSubtitlePlainTextAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "ExtractSubtitlePlainTextAction estrae testo semplice sottotitoli XML sentence item"
~~~

</details>

Estrae il testo di un file di sottotitoli XML concatenando gli `item` di ogni `sentence`. Codice: `app/Actions/Subtitle/ExtractSubtitlePlainTextAction.php:13-44`.

### Input

- `string $filePath`: percorso del file XML.

### Output

- `string`: testo degli item in ordine, ognuno seguito da uno spazio (nessun `trim`).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| EXTRACT-SUBTITLE-PLAIN-TEXT-INV-1 | Si leggono solo i percorsi `annotation/type/sentence/item`; altre strutture danno stringa vuota. | — (non dimostrato) |
| EXTRACT-SUBTITLE-PLAIN-TEXT-INV-2 | Il testo e' la concatenazione degli `item` nell'ordine del file, ciascuno seguito da uno spazio (nessun `trim`). | `EXTRACT-SUBTITLE-PLAIN-TEXT-INV-2` |

### Effetti collaterali

- Nessuno: lettura del file.

### Errori

- `Safe\realpath` e `Safe\simplexml_load_string` lanciano se il file non esiste o l'XML non è valido.

### Non fa

- Non usa i tempi dei sottotitoli.
- Non rimuove lo spazio finale.

### Prove

- `EXTRACT-SUBTITLE-PLAIN-TEXT-INV-1`: nessun test sul caso di struttura XML diversa.
- `EXTRACT-SUBTITLE-PLAIN-TEXT-INV-2`: `tests/Unit/Actions/Subtitle/SubtitleTextActionsTest.php` («plain text joins every item of the subtitle file»: `'Buongiorno a tutti Arrivederci '`).

<a id="parse-subtitle-xml-action-b3c161973f"></a>

## ParseSubtitleXmlAction

Fonte `contracts/parse-subtitle-xml-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — ParseSubtitleXmlAction"
action: "Modules\Media\Actions\Subtitle\ParseSubtitleXmlAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "ParseSubtitleXmlAction parsing sottotitoli XML timing start end millisecondi righe sentence item"
~~~

</details>

Legge un file di sottotitoli XML e produce una riga per ogni `item`, con inizio, fine, intervallo `HH:MM:SS,mmm` e testo. Codice: `app/Actions/Subtitle/ParseSubtitleXmlAction.php:16-102`.

### Input

- `string $filePath`: percorso del file. Solo l'estensione `xml` (minuscola o no) viene elaborata.

### Output

- `list<SubtitleRow>`: `sentence_i`, `item_i`, `start` e `end` in secondi (`ms / 1000`), `time`, `text`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PARSE-SUBTITLE-XML-INV-1 | Un file senza estensione o con estensione diversa da `xml` produce `[]` senza errore. | `PARSE-SUBTITLE-XML-INV-1` |
| PARSE-SUBTITLE-XML-INV-2 | Gli indici `sentence_i` e `item_i` partono da 0 e si resettano per ogni sentence. | `PARSE-SUBTITLE-XML-INV-2` |
| PARSE-SUBTITLE-XML-INV-3 | Il campo `time` ha la forma `HH:MM:SS,mmm,HH:MM:SS,mmm` e `start`/`end` sono in secondi (millisecondi / 1000). | `PARSE-SUBTITLE-XML-INV-3` |

### Effetti collaterali

- Lettura del file. Nessuna scrittura.

### Errori

- Un `item` senza attributi lancia `Exception` con un messaggio che contiene riga e classe.
- `Safe` lancia se il file non esiste o l'XML non è valido.

### Non fa

- Non legge SRT né altri formati: restituisce `[]`.
- Il `time` è calcolato dai secondi arrotondati al millisecondo.

### Prove

- `PARSE-SUBTITLE-XML-INV-1`: `tests/Unit/Actions/Subtitle/ParseSubtitleXmlActionTest.php` («a non xml extension yields no rows», «a path without extension yields no rows»).
- `PARSE-SUBTITLE-XML-INV-2`: stesso file: «every item becomes a row with normalised timings» (indici su `tests/Fixtures/subtitle.xml`).
- `PARSE-SUBTITLE-XML-INV-3`: stesso file: «every item becomes a row with normalised timings», «timecodes carry hours, minutes and milliseconds».

<a id="update-model-subtitle-field-action-e6da04f238"></a>

## UpdateModelSubtitleFieldAction

Fonte `contracts/update-model-subtitle-field-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — UpdateModelSubtitleFieldAction"
action: "Modules\Media\Actions\Subtitle\UpdateModelSubtitleFieldAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "UpdateModelSubtitleFieldAction salva testo sottotitoli su campo modello update fillable"
~~~

</details>

Estrae il testo di un sottotitolo e lo salva in un campo del modello. Codice: `app/Actions/Subtitle/UpdateModelSubtitleFieldAction.php:10-29`.

### Input

- `Model $model`: il modello da aggiornare.
- `string $filePath`: file XML di sottotitoli.
- `string $fieldName = 'txt'`: campo di destinazione.

### Output

- `Model`: lo stesso modello dopo `update()`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| UPDATE-MODEL-SUBTITLE-FIELD-INV-1 | Il valore salvato è quello restituito da `ExtractSubtitlePlainTextAction`. | `UPDATE-MODEL-SUBTITLE-FIELD-INV-1` |

### Effetti collaterali

- Un `UPDATE` sul modello tramite `update()` (eventi Eloquent inclusi).

### Errori

- Le eccezioni di `ExtractSubtitlePlainTextAction` si propagano.

### Non fa

- Se `$fieldName` non è `$fillable` il valore è scartato in silenzio, oppure lancia se `preventSilentlyDiscardingAttributes` è attivo (dipende dal modello, non verificato qui).
- Non controlla `$fieldName`.

### Prove

- `UPDATE-MODEL-SUBTITLE-FIELD-INV-1`: `tests/Unit/Actions/Subtitle/SubtitleTextActionsTest.php` («the plain text is stored on the requested model field»).
