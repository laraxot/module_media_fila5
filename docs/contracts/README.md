---
title: "Contratti del modulo Media"
type: index
tags: [contracts, actions, interfaces, media]
module: Media
status: active
created: 2026-11-18
updated: 2026-12-08
qmd: "media contracts readme azioni invarianti pest group upload percorsi s3 diagnostica"
---

# Contratti del modulo Media

Cosa promettono le Action di `app/Actions` e le interfacce di `app/Contracts`. Ogni Action ha il suo contratto e porta nel
docblock il marker `@contract docs/contracts/<file>.md`: il controllo e' in
`Modules/Xot/tests/Unit/Docs/ActionContractsAreCompleteTest.php`. Tabella operativa con la copertura Pest: index.md.

Leggili prima di chiamare o imitare il salvataggio degli allegati, il trattamento delle foto, la conversione dei video, i
percorsi degli upload temporanei o le diagnostiche AWS/S3: «Non fa» dice cosa l'Action lascia ad altri (validazione,
conversioni, transazioni) e «Limite noto» dice dove il codice di oggi non fa quello che ci si aspetta.

## Formato

Le Action sono riunite in un file per dominio, `type: contract-group`, con una sezione per Action: nei metadati della sezione c'è `action: <FQCN>` e i sei titoli sono di terzo livello. Un contratto può anche restare da solo: nome in kebab-case della classe (`strip-image-metadata-action.md`), frontmatter `type: contract` e
`action: <FQCN>`, queste sei sezioni nell'ordine `Input`, `Output`, `Invarianti`, `Effetti collaterali`, `Errori`, `Non fa`, e una
sezione finale `Prove` che dice quale test dimostra quale invariante (o perche' nessuno).

- Ogni invariante ha un ID stabile `<OPERAZIONE>-INV-<N>` (non si rinumera; un'invariante nuova prende il numero successivo).
  La colonna «Group Pest» contiene l'ID solo se un test lo ha come `->group('<ID>')`, altrimenti «— (non dimostrato)».
- Gli ID `RESOLVE-*` di `get-aws-s3-error-solution-action` e `get-media-exporter-action` restano quelli di prima del rename in `Get*`
  ([ADR Xot 0016](../../../Xot/docs/adr/0016-action-names-get-not-resolve.md)).
- Contratto, codice e test cambiano nello stesso commit.
- Regola canonica: [action-behavioral-contract](../../../Xot/docs/adr/rules/action-behavioral-contract.md); standard:
  [contract-authoring-standard](../../../Xot/docs/contracts/contract-authoring-standard.md); governance:
  [ADR 0012](../../../Xot/docs/adr/0012-behavioral-contract-governance.md); scheletro:
  behavioral-contract-template.

Lanciare le invarianti provate, da `laravel/`: `vendor/bin/pest Modules/Media/tests --group=<ID>` (per le altre darebbe zero test).
Pest scrive sul DB: usare il runner `bashscripts/tools/pest-scratch-db.sh`.

## File per dominio

- [Contratti: diagnostic](diagnostic.md): 21 contratti
- [Contratti: image](image.md): 3 contratti
- [Contratti: operazioni generali](operazioni-generali.md): 10 contratti
- [Contratti: s3](s3.md): 5 contratti
- [Contratti: subtitle](subtitle.md): 4 contratti
- [Contratti: temporary upload](temporary-upload.md): 3 contratti
- [Contratti: video](video.md): 6 contratti

## Contratti

### Allegati, upload e percorsi

- [attach-media-action](operazioni-generali.md#attach-media-action-1c022eebbf) — Classe vuota che usa solo il trait `QueueableAction`. Invarianti provate: 0/1.
- [generate-temporary-upload-path-action](operazioni-generali.md#generate-temporary-upload-path-action-e92da54941) — Genera il percorso di storage sotto `tmp/` per originale, conversioni e immagini responsive di un `Media`. Invarianti provate: 3/4.
- [get-attachments-schema-action](operazioni-generali.md#get-attachments-schema-action-697965ce45) — Costruisce un `FileUpload` Filament per ogni nome di allegato, con i limiti letti da `MediaConfigData`. Invarianti provate: 2/4.
- [get-effective-upload-limit-action](operazioni-generali.md#get-effective-upload-limit-action-313f717670) — Calcola il numero massimo di byte che un upload temporaneo Livewire può davvero portare nella richiesta web. Invarianti provate: 3/4.
- [get-temporary-upload-conversion-path-action](temporary-upload.md#get-temporary-upload-conversion-path-action-e5a73690a9) — Calcola il percorso `tmp/` delle conversioni di un upload temporaneo. Invarianti provate: 0/2.
- [get-temporary-upload-path-action](temporary-upload.md#get-temporary-upload-path-action-3f093784e4) — Calcola il percorso `tmp/` dell'upload originale di un media. Invarianti provate: 0/2.
- [get-temporary-upload-responsive-path-action](temporary-upload.md#get-temporary-upload-responsive-path-action-42725aa7a5) — Calcola il percorso `tmp/` delle immagini responsive di un upload temporaneo. Invarianti provate: 0/2.
- [save-attachments-action](operazioni-generali.md#save-attachments-action-1bd1cc06d1) — Importa in media library gli allegati caricati su un disco temporaneo e salva sul record il percorso relativo di ciascun media. Invarianti provate: 2/5.

### Immagini, video e sottotitoli

- [convert-srt-to-vtt-action](subtitle.md#convert-srt-to-vtt-action-8570cb3c6e) — Converte un file SRT in WebVTT: aggiunge l'intestazione `WEBVTT` e cambia la virgola in punto nei timestamp. Invarianti provate: 2/2.
- [convert-video-action](video.md#convert-video-action-9c396a4815) — Converte un video su un disco in X264 a 1000 kbps e restituisce l'URL del file prodotto. Invarianti provate: 0/2.
- [convert-video-by-convert-data-action](video.md#convert-video-by-convert-data-action-be886b9349) — Converte un video secondo un `ConvertData` e restituisce il nome del file prodotto. Invarianti provate: 1/3.
- [convert-video-by-media-convert-action](video.md#convert-video-by-media-convert-action-38e07e7527) — Converte un video secondo `ConvertData`, aggiorna il record `MediaConvert` con il progresso e ne registra la fine con `percentage = 100`. Invarianti provate: 2/4.
- [extract-subtitle-plain-text-action](subtitle.md#extract-subtitle-plain-text-action-3a6d6cff69) — Estrae il testo di un file di sottotitoli XML concatenando gli `item` di ogni `sentence`. Invarianti provate: 1/2.
- [get-media-exporter-action](operazioni-generali.md#get-media-exporter-action-88230c884e) — Verifica che il valore prodotto da una catena fluent FFmpeg sia un `MediaExporter` e lo restituisce invariato. Invarianti provate: 2/2.
- [get-video-duration-action](video.md#get-video-duration-action-bc434c84b3) — Restituisce la durata in secondi di un video sul disco. Invarianti provate: 0/1.
- [get-video-frame-content-action](video.md#get-video-frame-content-action-1bb42337b3) — Restituisce il contenuto binario del fotogramma a un dato secondo, in cache per un'ora. Invarianti provate: 0/2.
- [get-video-screenshot-action](video.md#get-video-screenshot-action-8b840c56fe) — Classe senza logica: dichiara solo la proprietà `$backoff = 3` e usa il trait `QueueableAction`. Invarianti provate: 0/1.
- [merge](image.md#merge-bea6d0bea8) — Unisce più immagini in verticale in un unico file PNG. Espone due punti di ingresso: `handle()` con percorsi assoluti e `execute()` con percorsi relativi a `public_path()`. Invarianti provate: 0/3.
- [parse-subtitle-xml-action](subtitle.md#parse-subtitle-xml-action-b3c161973f) — Legge un file di sottotitoli XML e produce una riga per ogni `item`, con inizio, fine, intervallo `HH:MM:SS,mmm` e testo. Invarianti provate: 3/3.
- [stream-video-action](operazioni-generali.md#stream-video-action-be4d5246ae) — Invia un file video dal disco al client con supporto all'header `Range`. Invarianti provate: 0/4.
- [strip-image-metadata-action](image.md#strip-image-metadata-action-4f53c820ec) — Riscrive l'originale JPEG o PNG di un media senza metadati (EXIF, posizione GPS, fotocamera, XMP, chunk di testo). Invarianti provate: 5/5.
- [svg-exists-action](image.md#svg-exists-action-be7d3201b6) — Dice se un nome di icona è registrato in uno dei set BladeUI Icons. Invarianti provate: 0/3.
- [update-model-subtitle-field-action](subtitle.md#update-model-subtitle-field-action-e6da04f238) — Estrae il testo di un sottotitolo e lo salva in un campo del modello. Invarianti provate: 1/1.

### Storage S3 e CloudFront

- [base-s3-action](s3.md#base-s3-action-e769b51387) — Classe astratta base delle Action S3: costruisce il client S3 e risolve bucket, region e credenziali. Invarianti provate: 0/2.
- [check-file-exists-action](s3.md#check-file-exists-action-a69c302cf8) — Dice se una chiave esiste nel bucket con `headObject`. Invarianti provate: 0/2.
- [delete-file-action](s3.md#delete-file-action-6776c726b8) — Cancella un oggetto dal bucket e restituisce un array di esito. Invarianti provate: 0/2.
- [get-cloud-front-signed-url-action](operazioni-generali.md#get-cloud-front-signed-url-action-e85731bc8a) — Genera un URL CloudFront firmato per una chiave S3. Invarianti provate: 0/2.
- [get-file-info-action](s3.md#get-file-info-action-22aea0d952) — Legge i metadati di un oggetto con `headObject`, senza scaricarlo. Invarianti provate: 0/2.
- [get-filesystem-adapter-action](operazioni-generali.md#get-filesystem-adapter-action-36239f4402) — Restituisce un disco come `FilesystemAdapter`, il tipo che espone `mimeType()`, `url()` e `temporaryUrl()`. Invarianti provate: 0/1.
- [upload-file-action](s3.md#upload-file-action-401725cff0) — Carica un file locale su S3 con `ObjectUploader` (multipart automatico per i file grandi). Invarianti provate: 0/3.

### Diagnostica AWS e S3

- [build-config-debug-data-action](diagnostic.md#build-config-debug-data-action-bb492f582d) — Compone il blocco «Configurazione» della diagnostica S3, mostrando i valori senza esporre i segreti. Invarianti provate: 0/2.
- [check-bucket-policy-action](diagnostic.md#check-bucket-policy-action-df3482dc12) — Legge la policy del bucket e la mostra formattata. Invarianti provate: 0/2.
- [create-filesystem-s3-client-action](diagnostic.md#create-filesystem-s3-client-action-0e4e370698) — Costruisce il client S3 e legge il nome del bucket dalla configurazione del disco `s3`. Invarianti provate: 0/2.
- [create-filesystem-sts-client-action](diagnostic.md#create-filesystem-sts-client-action-c9360f7b77) — Costruisce il client STS con le stesse credenziali e region del disco `s3`. Invarianti provate: 0/1.
- [format-debug-output-action](diagnostic.md#format-debug-output-action-442ce98e05) — Trasforma i blocchi di diagnostica in testo leggibile. Invarianti provate: 2/3.
- [get-aws-config-snapshot-action](diagnostic.md#get-aws-config-snapshot-action-b4febe75ea) — Restituisce uno snapshot delle variabili AWS e CloudFront, con la chiave di accesso troncata. Invarianti provate: 0/2.
- [get-aws-s3-error-solution-action](diagnostic.md#get-aws-s3-error-solution-action-ba078320c9) — Traduce un codice di errore AWS S3 in un suggerimento testuale. Invarianti provate: 2/2.
- [run-full-aws-diagnostic-action](diagnostic.md#run-full-aws-diagnostic-action-f88a2ed221) — Esegue in sequenza sette diagnostiche AWS e raccoglie i risultati per chiave. Invarianti provate: 0/1.
- [run-s3-save-test-action](diagnostic.md#run-s3-save-test-action-d8e24db5ee) — Salva un file di prova sul disco `s3`, genera URL CloudFront e temporanei, poi cancella il file di prova. Invarianti provate: 0/2.
- [test-bucket-permissions-action](diagnostic.md#test-bucket-permissions-action-ed6c741563) — Prova in sequenza i permessi del bucket: list, put, get, delete di un oggetto di prova. Invarianti provate: 0/2.
- [test-cloud-front-config-action](diagnostic.md#test-cloud-front-config-action-eae44023a8) — Mostra i valori CloudFront letti dalla config, senza verificarli. Invarianti provate: 0/2.
- [test-cloud-front-connection-action](diagnostic.md#test-cloud-front-connection-action-facadbaf50) — Controlla che la config CloudFront sia completa e genera un URL firmato di prova. Invarianti provate: 0/2.
- [test-cloud-front-signed-urls-action](diagnostic.md#test-cloud-front-signed-urls-action-d60eccc07a) — Controlla che siano presenti URL base, key pair e chiave privata CloudFront. Invarianti provate: 0/2.
- [test-connection-details-action](diagnostic.md#test-connection-details-action-6035ce829f) — Verifica il bucket con `headBucket`, legge la sua region con `getBucketLocation` e la confronta con la config. Invarianti provate: 0/2.
- [test-credentials-action](diagnostic.md#test-credentials-action-536f2c9d61) — Verifica le credenziali con STS `GetCallerIdentity` e restituisce account e ARN. Invarianti provate: 0/2.
- [test-file-upload-download-action](diagnostic.md#test-file-upload-download-action-8d43478d0c) — Prova upload, download, confronto del contenuto, esistenza e dimensione di un file su S3. Invarianti provate: 0/2.
- [test-iam-credentials-action](diagnostic.md#test-iam-credentials-action-3b3e7d9968) — Verifica le credenziali chiamando STS `GetCallerIdentity`. Invarianti provate: 0/2.
- [test-iam-policies-action](diagnostic.md#test-iam-policies-action-b830edd5bc) — Verifica indirettamente le policy IAM provando `headBucket` e `listObjectsV2` sul bucket. Invarianti provate: 0/1.
- [test-s3-connection-action](diagnostic.md#test-s3-connection-action-8ad477aeed) — Verifica la raggiungibilità del bucket con `headBucket`. Invarianti provate: 0/2.
- [test-s3-file-operations-action](diagnostic.md#test-s3-file-operations-action-f38b4dbe88) — Prova su S3 un ciclo completo: scrittura di un file di test, lettura, cancellazione. Invarianti provate: 0/2.
- [test-s3-permissions-action](diagnostic.md#test-s3-permissions-action-edc8574422) — Verifica il permesso di listare il bucket con `listObjectsV2` (`MaxKeys=1`). Invarianti provate: 0/1.

### Interfacce

- [path-generator](operazioni-generali.md#path-generator-1bc02dbf86) — Interfacce in `app/Contracts/PathGenerator.php` e `app/Contracts/PathGeneratorContract.php`: tre metodi che restituiscono la cartella di un `Modules\Media\Models\Media`. Invarianti provate: 0/2.

## Stato di copertura

- 52 contratti: 51 Action e 1 per le interfacce di `app/Contracts`; ogni Action di `app/Actions` ha il marker `@contract` tranne i due doppioni `Resolve*` (vedi sotto).
- Invarianti: **31 provate su 117** (26%): per ciascuna esiste un `->group('<ID>')` in un test che la verifica per lettura.
  Le 86 restanti sono dichiarate «— (non dimostrato)».
- I test sono stati abbinati leggendoli, non eseguendoli (Pest non e' stato lanciato nella passata che li ha annotati).
  Prima di fidarsi di un gruppo: `vendor/bin/pest Modules/Media/tests --group=<ID>`.
- I contratti delle 51 Action erano stati cancellati dal working tree dalla sync dell'altra macchina (commit `9a3f852f`,
  «tetto 100 md»); sono stati riscritti dalla versione di `0b4d7d39`, riletti uno a uno contro il codice di oggi e portati al
  formato corrente. Il testo storico compresso resta in [../wiki/digests/overflow-history.md](../wiki/reference/raccolta-funzionalita.md#documenti-condensati-a67bf47cb7) (fonte da verificare, non verita').

## Backlog contract

- Nessuna Action di `app/Actions` e' senza contratto. I due doppioni `Resolve*` (`ResolveMediaExporterAction`, `ResolveAwsS3ErrorSolutionAction`, copie senza chiamanti delle classi `Get*`) sono stati rimossi il 2026-12-11 (issue #320; [ADR Xot 0016](../../../Xot/docs/adr/0016-action-names-get-not-resolve.md)).
- Le due interfacce di `app/Contracts` hanno il contratto [path-generator](operazioni-generali.md#path-generator-1bc02dbf86); la proposta e' eliminarle (nessun uso).

## Backlog test

Nessun test nuovo e' stato scritto: ogni riga e' un'invariante da dimostrare con un test Pest che porti `->group('<ID>')`.
«Nessun test» (67 invarianti) = nessun test tocca la regola; «debole o difettoso» (19) = un test tocca la classe ma non la regola, o la prova solo in parte, o e' scritto in modo da passare comunque (dettaglio nella sezione `Prove` del contratto). Gli ID sono `<SCOPE>-INV-<N>`: lo scope e' nel contratto.

| Contratto | Nessun test | Test debole o difettoso (vedi `Prove`) |
|---|---|---|
| [attach-media-action](operazioni-generali.md#attach-media-action-1c022eebbf) | `INV-1` | — |
| [base-s3-action](s3.md#base-s3-action-e769b51387) | `INV-2` | `INV-1` |
| [build-config-debug-data-action](diagnostic.md#build-config-debug-data-action-bb492f582d) | `INV-1`, `INV-2` | — |
| [check-bucket-policy-action](diagnostic.md#check-bucket-policy-action-df3482dc12) | `INV-1`, `INV-2` | — |
| [check-file-exists-action](s3.md#check-file-exists-action-a69c302cf8) | `INV-2` | `INV-1` |
| [convert-video-action](video.md#convert-video-action-9c396a4815) | `INV-2` | `INV-1` |
| [convert-video-by-convert-data-action](video.md#convert-video-by-convert-data-action-be886b9349) | `INV-1`, `INV-2` | — |
| [convert-video-by-media-convert-action](video.md#convert-video-by-media-convert-action-38e07e7527) | `INV-1`, `INV-3` | — |
| [create-filesystem-s3-client-action](diagnostic.md#create-filesystem-s3-client-action-0e4e370698) | `INV-2` | `INV-1` |
| [create-filesystem-sts-client-action](diagnostic.md#create-filesystem-sts-client-action-c9360f7b77) | — | `INV-1` |
| [delete-file-action](s3.md#delete-file-action-6776c726b8) | `INV-2` | `INV-1` |
| [extract-subtitle-plain-text-action](subtitle.md#extract-subtitle-plain-text-action-3a6d6cff69) | `INV-1` | — |
| [format-debug-output-action](diagnostic.md#format-debug-output-action-442ce98e05) | `INV-3` | — |
| [generate-temporary-upload-path-action](operazioni-generali.md#generate-temporary-upload-path-action-e92da54941) | — | `INV-1` |
| [get-attachments-schema-action](operazioni-generali.md#get-attachments-schema-action-697965ce45) | `INV-3` | `INV-4` |
| [get-aws-config-snapshot-action](diagnostic.md#get-aws-config-snapshot-action-b4febe75ea) | `INV-1`, `INV-2` | — |
| [get-cloud-front-signed-url-action](operazioni-generali.md#get-cloud-front-signed-url-action-e85731bc8a) | `INV-1`, `INV-2` | — |
| [get-effective-upload-limit-action](operazioni-generali.md#get-effective-upload-limit-action-313f717670) | — | `INV-2` |
| [get-file-info-action](s3.md#get-file-info-action-22aea0d952) | `INV-1` | `INV-2` |
| [get-filesystem-adapter-action](operazioni-generali.md#get-filesystem-adapter-action-36239f4402) | `INV-1` | — |
| [get-temporary-upload-conversion-path-action](temporary-upload.md#get-temporary-upload-conversion-path-action-e5a73690a9) | `INV-1`, `INV-2` | — |
| [get-temporary-upload-path-action](temporary-upload.md#get-temporary-upload-path-action-3f093784e4) | `INV-1`, `INV-2` | — |
| [get-temporary-upload-responsive-path-action](temporary-upload.md#get-temporary-upload-responsive-path-action-42725aa7a5) | `INV-1`, `INV-2` | — |
| [get-video-duration-action](video.md#get-video-duration-action-bc434c84b3) | `INV-1` | — |
| [get-video-frame-content-action](video.md#get-video-frame-content-action-1bb42337b3) | `INV-2` | `INV-1` |
| [get-video-screenshot-action](video.md#get-video-screenshot-action-8b840c56fe) | — | `INV-1` |
| [merge](image.md#merge-bea6d0bea8) | `INV-1`, `INV-2`, `INV-3` | — |
| [path-generator](operazioni-generali.md#path-generator-1bc02dbf86) | — | `INV-1`, `INV-2` |
| [run-full-aws-diagnostic-action](diagnostic.md#run-full-aws-diagnostic-action-f88a2ed221) | `INV-1` | — |
| [run-s3-save-test-action](diagnostic.md#run-s3-save-test-action-d8e24db5ee) | `INV-1`, `INV-2` | — |
| [save-attachments-action](operazioni-generali.md#save-attachments-action-1bd1cc06d1) | `INV-3` | `INV-1`, `INV-2` |
| [stream-video-action](operazioni-generali.md#stream-video-action-be4d5246ae) | `INV-2`, `INV-4` | `INV-1`, `INV-3` |
| [svg-exists-action](image.md#svg-exists-action-be7d3201b6) | `INV-1`, `INV-2`, `INV-3` | — |
| [test-bucket-permissions-action](diagnostic.md#test-bucket-permissions-action-ed6c741563) | `INV-1`, `INV-2` | — |
| [test-cloud-front-config-action](diagnostic.md#test-cloud-front-config-action-eae44023a8) | `INV-1`, `INV-2` | — |
| [test-cloud-front-connection-action](diagnostic.md#test-cloud-front-connection-action-facadbaf50) | `INV-1`, `INV-2` | — |
| [test-cloud-front-signed-urls-action](diagnostic.md#test-cloud-front-signed-urls-action-d60eccc07a) | `INV-1`, `INV-2` | — |
| [test-connection-details-action](diagnostic.md#test-connection-details-action-6035ce829f) | `INV-1`, `INV-2` | — |
| [test-credentials-action](diagnostic.md#test-credentials-action-536f2c9d61) | `INV-1`, `INV-2` | — |
| [test-file-upload-download-action](diagnostic.md#test-file-upload-download-action-8d43478d0c) | `INV-1`, `INV-2` | — |
| [test-iam-credentials-action](diagnostic.md#test-iam-credentials-action-3b3e7d9968) | `INV-1`, `INV-2` | — |
| [test-iam-policies-action](diagnostic.md#test-iam-policies-action-b830edd5bc) | `INV-1` | — |
| [test-s3-connection-action](diagnostic.md#test-s3-connection-action-8ad477aeed) | `INV-1`, `INV-2` | — |
| [test-s3-file-operations-action](diagnostic.md#test-s3-file-operations-action-f38b4dbe88) | `INV-1`, `INV-2` | — |
| [test-s3-permissions-action](diagnostic.md#test-s3-permissions-action-edc8574422) | `INV-1` | — |
| [upload-file-action](s3.md#upload-file-action-401725cff0) | `INV-2`, `INV-3` | `INV-1` |

Difetti di test visti: `tests/Unit/Actions/GetAttachmentsSchemaActionTest.php` («has correct max size») asserisce byte contro un valore in KB;
`tests/Unit/MediaCoverage100RemainingTest.php` avvolge molte chiamate in `try/catch (\Throwable)` e passa anche se l'Action lancia.

## Da ripulire (richiede una decisione umana)

- `index.md` e questo README descrivono lo stesso elenco: proposta, tenere solo il README.
- `path-generator-1.md.old`: copia con suffisso numerico di `path-generator.md`; proposta, eliminarla.

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Media** (repository Git `module_media_fila5`, potenzialmente indipendente). I contratti restano accanto alle Action, interfacce o superfici di questo package: root e Xot definiscono lo standard, non copiano le promesse. Il formato dei contratti è quello descritto sopra. Ogni ID di invariante è stabile e punta a un `->group('<ID>')` Pest effettivo, oppure è segnato `non dimostrata`; senza classe PHP non si inventano Action o contratti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [standard di authoring Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/contracts/contract-authoring-standard.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [ADR del package](../adr/README.md).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie dei contratti.
