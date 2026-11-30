---
<<<<<<< HEAD
issues: []
discussions: []
title: "PathGenerator e PathGeneratorContract (interfacce)"
module: "Media"
type: concept
tags: [path, generator, contracts, interface]
created: 2026-07-14
updated: 2026-11-24
qmd: "path generator"
related:
  - "../webm.md"
=======
title: "Contratto — PathGenerator e PathGeneratorContract (interfacce)"
type: contract
interface: "Modules\\Media\\Contracts\\PathGenerator"
module: Media
status: accepted
created: 2026-07-14
updated: 2026-11-26
qmd: "path generator interfaccia PathGeneratorContract Spatie DefaultPathGenerator"
>>>>>>> laraxot/dev
---

# PathGenerator e PathGeneratorContract

<<<<<<< HEAD
Interfacce in `app/Contracts/PathGenerator.php` e `app/Contracts/PathGeneratorContract.php`: firme identiche, tre metodi
che restituiscono la cartella di un `Modules\Media\Models\Media`. Definiscono il contratto per la generazione dei percorsi
dei file media nel sistema.

| Metodo | Restituisce |
|---|---|
| `getPath(Media $media): string` | cartella del file originale |
| `getPathForConversions(Media $media): string` | cartella delle conversioni |
| `getPathForResponsiveImages(Media $media): string` | cartella delle immagini responsive |

Ogni metodo riceve `$media`, l'istanza del modello Media, e ritorna il percorso come stringa.

Stato verificato (2026-11-24): nessuna classe del repo implementa o usa nessuna delle due interfacce. Il generatore di percorso
effettivo e' quello di Spatie configurato in `config/media-library.php` (`path_generator` =
`Spatie\MediaLibrary\Support\PathGenerator\DefaultPathGenerator`). La versione precedente di questa pagina citava come
implementazione `TemporaryUploadPathGenerator` (con una pagina `support/temporary_upload_path_generator.md`): né la classe né
la pagina esistono nel checkout.

Per chi scrive codice nuovo: implementare l'interfaccia di Spatie; le due interfacce del modulo sono doppioni da eliminare,
non un modello da seguire. Un percorso generato non deve dipendere da input dell'utente (niente path traversal).

## Buone pratiche per chi implementa

- Tipizzazione stretta e PHPDoc su tutti i metodi.
- Percorsi coerenti tra le implementazioni e unici per ogni file generato.
- Validare sempre gli input, evitare path traversal e gestire correttamente i caratteri speciali.

## Manutenzione

- Aggiornare questa pagina quando si modificano i metodi.
- Verificare che ogni implementazione rispetti il contratto.
- Testare la generazione dei percorsi in condizioni diverse.
=======
Interfacce in `app/Contracts/PathGenerator.php` e `app/Contracts/PathGeneratorContract.php`: tre metodi che restituiscono la cartella di un
`Modules\Media\Models\Media`. Non sono un'Action: il contratto descrive cosa promettono le interfacce e dice che oggi nessuno le usa.

## Input

- `Media $media`: l'istanza del modello Media, per `getPath()`, `getPathForConversions()`, `getPathForResponsiveImages()`.

## Output

- `string`: cartella del file originale, delle conversioni, delle immagini responsive.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| PATH-GENERATOR-INV-1 | `PathGenerator` e `PathGeneratorContract` dichiarano gli stessi tre metodi con la stessa firma `(Media): string`. | — (non dimostrato) |
| PATH-GENERATOR-INV-2 | Nessuna classe del repo implementa o usa le due interfacce (da `laravel/`: `rg -n 'Media\\Contracts\\' Modules Themes --glob '*.php'` senza risultati; le sole altre occorrenze del nome sono commenti di config e titoli di test): il generatore effettivo e' `Spatie\MediaLibrary\Support\PathGenerator\DefaultPathGenerator` (`config/media-library.php:106`, `config/local/fixcity/media-library.php:99`, percorsi da `laravel/`). | — (non dimostrato) |

## Effetti collaterali

- Nessuno: sono interfacce.

## Errori

- Nessuno.

## Non fa

- Non e' implementata da `GenerateTemporaryUploadPathAction`, che espone gli stessi tre metodi senza `implements` (vedi [generate-temporary-upload-path-action](generate-temporary-upload-path-action.md)).
- Le due interfacce sono doppioni da eliminare, non un modello per codice nuovo: chi scrive un generatore implementa quello di Spatie. Un percorso generato non deve dipendere da input dell'utente (niente path traversal).
- Una versione precedente della pagina citava `TemporaryUploadPathGenerator` e una pagina `support/temporary_upload_path_generator.md`: ne' la classe ne' la pagina esistono.

## Prove

- `PATH-GENERATOR-INV-1`, `-2`: nessun test; verifica per lettura di `app/Contracts/*.php` e con il comando `rg` indicato.

## Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Contracts/PathGenerator.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).
>>>>>>> laraxot/dev
