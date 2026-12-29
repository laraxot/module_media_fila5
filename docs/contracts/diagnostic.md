---
title: "Contratti: diagnostic — modulo Media"
type: contract-group
module: Media
owner: Media
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "Media Contratti: diagnostic contratto invarianti"
---

# Contratti: diagnostic

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [BuildConfigDebugDataAction](#build-config-debug-data-action-bb492f582d) · `contracts/build-config-debug-data-action.md` · stato accepted
- [CheckBucketPolicyAction](#check-bucket-policy-action-df3482dc12) · `contracts/check-bucket-policy-action.md` · stato accepted
- [CreateFilesystemS3ClientAction](#create-filesystem-s3-client-action-0e4e370698) · `contracts/create-filesystem-s3-client-action.md` · stato accepted
- [CreateFilesystemStsClientAction](#create-filesystem-sts-client-action-c9360f7b77) · `contracts/create-filesystem-sts-client-action.md` · stato accepted
- [FormatDebugOutputAction](#format-debug-output-action-442ce98e05) · `contracts/format-debug-output-action.md` · stato accepted
- [GetAwsConfigSnapshotAction](#get-aws-config-snapshot-action-b4febe75ea) · `contracts/get-aws-config-snapshot-action.md` · stato accepted
- [GetAwsS3ErrorSolutionAction](#get-aws-s3-error-solution-action-ba078320c9) · `contracts/get-aws-s3-error-solution-action.md` · stato accepted
- [RunFullAwsDiagnosticAction](#run-full-aws-diagnostic-action-f88a2ed221) · `contracts/run-full-aws-diagnostic-action.md` · stato accepted
- [RunS3SaveTestAction](#run-s3-save-test-action-d8e24db5ee) · `contracts/run-s3-save-test-action.md` · stato accepted
- [TestBucketPermissionsAction](#test-bucket-permissions-action-ed6c741563) · `contracts/test-bucket-permissions-action.md` · stato accepted
- [TestCloudFrontConfigAction](#test-cloud-front-config-action-eae44023a8) · `contracts/test-cloud-front-config-action.md` · stato accepted
- [TestCloudFrontConnectionAction](#test-cloud-front-connection-action-facadbaf50) · `contracts/test-cloud-front-connection-action.md` · stato accepted
- [TestCloudFrontSignedUrlsAction](#test-cloud-front-signed-urls-action-d60eccc07a) · `contracts/test-cloud-front-signed-urls-action.md` · stato accepted
- [TestConnectionDetailsAction](#test-connection-details-action-6035ce829f) · `contracts/test-connection-details-action.md` · stato accepted
- [TestCredentialsAction](#test-credentials-action-536f2c9d61) · `contracts/test-credentials-action.md` · stato accepted
- [TestFileUploadDownloadAction](#test-file-upload-download-action-8d43478d0c) · `contracts/test-file-upload-download-action.md` · stato accepted
- [TestIamCredentialsAction](#test-iam-credentials-action-3b3e7d9968) · `contracts/test-iam-credentials-action.md` · stato accepted
- [TestIamPoliciesAction](#test-iam-policies-action-b830edd5bc) · `contracts/test-iam-policies-action.md` · stato accepted
- [TestS3ConnectionAction](#test-s3-connection-action-8ad477aeed) · `contracts/test-s3-connection-action.md` · stato accepted
- [TestS3FileOperationsAction](#test-s3-file-operations-action-f38b4dbe88) · `contracts/test-s3-file-operations-action.md` · stato accepted
- [TestS3PermissionsAction](#test-s3-permissions-action-edc8574422) · `contracts/test-s3-permissions-action.md` · stato accepted

<a id="build-config-debug-data-action-bb492f582d"></a>

## BuildConfigDebugDataAction

Fonte `contracts/build-config-debug-data-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — BuildConfigDebugDataAction"
action: "Modules\Media\Actions\Diagnostic\S3\BuildConfigDebugDataAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "BuildConfigDebugDataAction diagnostica S3 configurazione debug segreto mascherato presenza CloudFront"
~~~

</details>

Compone il blocco «Configurazione» della diagnostica S3, mostrando i valori senza esporre i segreti. Codice: `app/Actions/Diagnostic/S3/BuildConfigDebugDataAction.php:9-44`.

### Input

- Nessuno. Legge `filesystems.disks.s3.*` e `services.cloudfront.*`.

### Output

- `array<string, mixed>`: `title` (`📋 Configuration`), `status=info`, `data` con chiave AWS troncata, presenza (✅/❌) di secret e chiave privata CloudFront, region, bucket, `AWS_USE_PATH_STYLE_ENDPOINT` (default `'false'`), URL e key pair CloudFront.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| BUILD-CONFIG-DEBUG-DATA-INV-1 | Il segreto AWS e la chiave privata CloudFront compaiono solo come presenza, mai come valore. | — (non dimostrato) |
| BUILD-CONFIG-DEBUG-DATA-INV-2 | La chiave di accesso è troncata a 8 caratteri più `...`. | — (non dimostrato) |

### Effetti collaterali

- Nessuno.

### Errori

- Nessuno.

### Non fa

- Non valida la configurazione.
- Legge CloudFront da `services.cloudfront`, mentre `Aws/GetAwsConfigSnapshotAction` e `Aws/TestCloudFrontConfigAction` leggono `filesystems.cloudfront` (non definito): le due diagnostiche danno risultati diversi.
- Limite noto: `services.cloudfront` non e' definito in `config/`: `CLOUDFRONT_*` risultano `null` e la chiave privata «❌ Missing».

### Prove

- `BUILD-CONFIG-DEBUG-DATA-INV-1`: nessuno.
- `BUILD-CONFIG-DEBUG-DATA-INV-2`: nessuno.

<a id="check-bucket-policy-action-df3482dc12"></a>

## CheckBucketPolicyAction

Fonte `contracts/check-bucket-policy-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — CheckBucketPolicyAction"
action: "Modules\Media\Actions\Diagnostic\S3\CheckBucketPolicyAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "CheckBucketPolicyAction diagnostica policy bucket S3 NoSuchBucketPolicy JSON"
~~~

</details>

Legge la policy del bucket e la mostra formattata. Codice: `app/Actions/Diagnostic/S3/CheckBucketPolicyAction.php:14-63`.

### Input

- Nessuno. Usa `CreateFilesystemS3ClientAction`.

### Output

- Policy presente: `status=info`, `data` con `Policy Exists` e la policy in JSON indentato.
- `NoSuchBucketPolicy`: `status=info`, `Policy Exists = ℹ️ No (This is usually OK)`.
- Altro `AwsException`: `status=error`, `Error` (codice) e `Message`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CHECK-BUCKET-POLICY-INV-1 | L'assenza di policy (`NoSuchBucketPolicy`) non è un errore. | — (non dimostrato) |
| CHECK-BUCKET-POLICY-INV-2 | Il JSON della policy viene decodificato e ricodificato con indentazione. | — (non dimostrato) |

### Effetti collaterali

- Una richiesta di sola lettura (`getBucketPolicy`).

### Errori

- `AwsException` convertito in `status=error`.
- JSON non valido: `Safe\json_decode` lancia un'eccezione che non viene catturata e si propaga.

### Non fa

- Non valuta la policy (nessun controllo di permessi effettivi).

### Prove

- `CHECK-BUCKET-POLICY-INV-1`: nessuno.
- `CHECK-BUCKET-POLICY-INV-2`: nessuno.

<a id="create-filesystem-s3-client-action-0e4e370698"></a>

## CreateFilesystemS3ClientAction

Fonte `contracts/create-filesystem-s3-client-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — CreateFilesystemS3ClientAction"
action: "Modules\Media\Actions\Diagnostic\Aws\CreateFilesystemS3ClientAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "CreateFilesystemS3ClientAction diagnostica AWS client S3 bucket filesystems config credenziali"
~~~

</details>

Costruisce il client S3 e legge il nome del bucket dalla configurazione del disco `s3`. Codice: `app/Actions/Diagnostic/Aws/CreateFilesystemS3ClientAction.php:10-39`.

### Input

- Nessuno. Legge `filesystems.disks.s3.{region,key,secret,bucket}`.

### Output

- `execute()`: `S3Client` (versione `latest`, region con default `eu-west-1` se la chiave non esiste).
- `bucket()`: `string`, oppure `''` se il valore non è una stringa.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CREATE-FILESYSTEM-S3-CLIENT-INV-1 | Il client usa le credenziali del disco `s3` e la region di config, con default `eu-west-1` solo quando la chiave manca. | — (non dimostrato) |
| CREATE-FILESYSTEM-S3-CLIENT-INV-2 | `bucket()` non lancia mai: un valore non stringa diventa `''`. | — (non dimostrato) |

### Effetti collaterali

- Nessuno: il client è costruito in memoria, nessuna chiamata di rete.

### Errori

- Nessuno gestito. Un valore `null` esplicito nella config non attiva il default della region.

### Non fa

- Non verifica le credenziali: quello è compito dei consumer (`Test*Action`).
- Non è un `BaseS3Action`: legge la config `filesystems.disks.s3`, mentre `S3/BaseS3Action` legge `media.aws.*`.

### Prove

- `CREATE-FILESYSTEM-S3-CLIENT-INV-1`: `tests/Unit/Actions/DiagnosticActionsTest.php` (verifica il tipo di ritorno, nient'altro).
- `CREATE-FILESYSTEM-S3-CLIENT-INV-2`: nessuno.

<a id="create-filesystem-sts-client-action-c9360f7b77"></a>

## CreateFilesystemStsClientAction

Fonte `contracts/create-filesystem-sts-client-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — CreateFilesystemStsClientAction"
action: "Modules\Media\Actions\Diagnostic\Aws\CreateFilesystemStsClientAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "CreateFilesystemStsClientAction diagnostica AWS STS client credenziali filesystems config"
~~~

</details>

Costruisce il client STS con le stesse credenziali e region del disco `s3`. Codice: `app/Actions/Diagnostic/Aws/CreateFilesystemStsClientAction.php:10-32`.

### Input

- Nessuno. Legge `filesystems.disks.s3.{region,key,secret}`.

### Output

- `StsClient` (versione `latest`, region default `eu-west-1`).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| CREATE-FILESYSTEM-STS-CLIENT-INV-1 | Il client usa le stesse credenziali e la stessa region del client S3 costruito da `CreateFilesystemS3ClientAction`. | — (non dimostrato) |

### Effetti collaterali

- Nessuno: nessuna chiamata di rete alla costruzione.

### Errori

- Nessuno gestito.

### Non fa

- Non chiama `getCallerIdentity()`: lo fanno `Diagnostic/Aws/TestIamCredentialsAction` e `Diagnostic/S3/TestCredentialsAction`.

### Prove

- `CREATE-FILESYSTEM-STS-CLIENT-INV-1`: `tests/Unit/Actions/DiagnosticActionsTest.php` (solo tipo di ritorno).

<a id="format-debug-output-action-442ce98e05"></a>

## FormatDebugOutputAction

Fonte `contracts/format-debug-output-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — FormatDebugOutputAction"
action: "Modules\Media\Actions\Diagnostic\S3\FormatDebugOutputAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "FormatDebugOutputAction formatta output diagnostica testo blocchi title status data"
~~~

</details>

Trasforma i blocchi di diagnostica in testo leggibile. Codice: `app/Actions/Diagnostic/S3/FormatDebugOutputAction.php:11-108`.

### Input

- `array<string, mixed> $debugResults`: lista di blocchi con `title`, `status`, `data`.
- `string $emptyMessage`: testo restituito se la lista è vuota.

### Output

- `string`: blocchi uniti con `\n`. Ogni blocco ha intestazione `=== title ===`, riga `Status:`, righe `chiave: valore` (array in JSON indentato) e una linea di 50 trattini.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| FORMAT-DEBUG-OUTPUT-INV-1 | Lista vuota → `$emptyMessage` invariato. | `FORMAT-DEBUG-OUTPUT-INV-1` |
| FORMAT-DEBUG-OUTPUT-INV-2 | Un valore che non e' un array, o un blocco a cui manca `title`, `status` o `data`, viene ignorato in silenzio (`isset`: anche un `data` presente ma `null`). | `FORMAT-DEBUG-OUTPUT-INV-2` |
| FORMAT-DEBUG-OUTPUT-INV-3 | Valori non stringa né scalari né `Stringable` diventano stringa vuota. | — (non dimostrato) |

### Effetti collaterali

- Nessuno.

### Errori

- Nessuno dichiarato. `Safe\json_encode` lancia se la codifica fallisce.

### Non fa

- Non applica escape: il testo è destinato a un blocco preformattato, non a HTML.

### Prove

- `FORMAT-DEBUG-OUTPUT-INV-1`: `tests/Unit/Actions/Diagnostic/FormatDebugOutputActionTest.php` («empty results fall back to the given message»).
- `FORMAT-DEBUG-OUTPUT-INV-2`: stesso file: «entries that are not arrays or lack the required keys are skipped» (un valore scalare e un blocco con solo `title`); nessun test usa un `data` `null`.
- `FORMAT-DEBUG-OUTPUT-INV-3`: nessun test.

<a id="get-aws-config-snapshot-action-b4febe75ea"></a>

## GetAwsConfigSnapshotAction

Fonte `contracts/get-aws-config-snapshot-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetAwsConfigSnapshotAction"
action: "Modules\Media\Actions\Diagnostic\Aws\GetAwsConfigSnapshotAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "GetAwsConfigSnapshotAction snapshot configurazione AWS diagnostica chiave mascherata CloudFront"
~~~

</details>

Restituisce uno snapshot delle variabili AWS e CloudFront, con la chiave di accesso troncata. Codice: `app/Actions/Diagnostic/Aws/GetAwsConfigSnapshotAction.php:9-37`.

### Input

- Nessuno. Legge `filesystems.disks.s3.{key,region,bucket}` e `filesystems.cloudfront.{url,key_pair_id}`.

### Output

- `array<string, mixed>` con le chiavi `AWS_ACCESS_KEY_ID`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, `CLOUDFRONT_URL`, `CLOUDFRONT_KEY_PAIR_ID`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GET-AWS-CONFIG-SNAPSHOT-INV-1 | `AWS_ACCESS_KEY_ID` mostra i primi 8 caratteri seguiti da `...`; il segreto non compare mai nell'output. | — (non dimostrato) |
| GET-AWS-CONFIG-SNAPSHOT-INV-2 | Se la chiave non è una stringa il valore è `''`. | — (non dimostrato) |

### Effetti collaterali

- Nessuno: sola lettura di configurazione, nessuna I/O.

### Errori

- Nessuno.

### Non fa

- Una chiave con meno di 8 caratteri viene mostrata intera, seguita da `...`.
- `filesystems.cloudfront` non esiste in `config/filesystems.php`: i due valori CloudFront sono sempre `null`. Nemmeno `services.cloudfront` (letta da `CloudFrontData::make()`) e' definita in `config/` (`grep -rIli cloudfront config Modules/*/config` senza risultati).

### Prove

- `GET-AWS-CONFIG-SNAPSHOT-INV-1`: nessuno.
- `GET-AWS-CONFIG-SNAPSHOT-INV-2`: nessuno.

<a id="get-aws-s3-error-solution-action-ba078320c9"></a>

## GetAwsS3ErrorSolutionAction

Fonte `contracts/get-aws-s3-error-solution-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetAwsS3ErrorSolutionAction"
action: "Modules\Media\Actions\Diagnostic\Aws\GetAwsS3ErrorSolutionAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "ResolveAwsS3ErrorSolutionAction codice errore AWS S3 soluzione suggerita diagnostica"
~~~

</details>

Traduce un codice di errore AWS S3 in un suggerimento testuale. Codice: `app/Actions/Diagnostic/Aws/GetAwsS3ErrorSolutionAction.php:9-34`.

Era `ResolveAwsS3ErrorSolutionAction`: rinominata in `Get*` dall'[ADR Xot 0016](../../../Xot/docs/adr/0016-action-names-get-not-resolve.md); gli ID `RESOLVE-*` restano invariati (ID stabili). Il vecchio file `Diagnostic/Aws/ResolveAwsS3ErrorSolutionAction.php` era un doppione senza chiamanti ed e' stato rimosso il 2026-12-11 (issue #320).

### Input

- `?string $errorCode`: codice AWS, oppure `null`.

### Output

- `string`: suggerimento. Mappa fissa di cinque codici (`SignatureDoesNotMatch`, `AccessDenied`, `NoSuchBucket`, `InvalidAccessKeyId`, `BucketRegionError`).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| RESOLVE-AWS-S3-ERROR-SOLUTION-INV-1 | `null` restituisce il messaggio fisso «Unknown error - check AWS credentials and configuration». | `RESOLVE-AWS-S3-ERROR-SOLUTION-INV-1` |
| RESOLVE-AWS-S3-ERROR-SOLUTION-INV-2 | Un codice fuori mappa produce «Consult AWS documentation for error: <codice>». | `RESOLVE-AWS-S3-ERROR-SOLUTION-INV-2` |

### Effetti collaterali

- Nessuno.

### Errori

- Nessuno.

### Non fa

- Non chiama AWS e non verifica che il codice sia reale.

### Prove

- `RESOLVE-AWS-S3-ERROR-SOLUTION-INV-1`: `tests/Unit/Actions/DiagnosticActionsTest.php` («keeps AWS S3 error solution behavior»).
- `RESOLVE-AWS-S3-ERROR-SOLUTION-INV-2`: stesso test (codice `UnknownCode`; la mappa dei cinque codici e' provata solo per `AccessDenied`).

<a id="run-full-aws-diagnostic-action-f88a2ed221"></a>

## RunFullAwsDiagnosticAction

Fonte `contracts/run-full-aws-diagnostic-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — RunFullAwsDiagnosticAction"
action: "Modules\Media\Actions\Diagnostic\Aws\RunFullAwsDiagnosticAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "RunFullAwsDiagnosticAction diagnostica completa AWS S3 CloudFront IAM esegue tutti i test"
~~~

</details>

Esegue in sequenza sette diagnostiche AWS e raccoglie i risultati per chiave. Codice: `app/Actions/Diagnostic/Aws/RunFullAwsDiagnosticAction.php:9-33`.

### Input

- Nessuno. Le diagnostiche leggono la configurazione `filesystems`.

### Output

- `array<string, mixed>` con le chiavi `s3`, `s3_permissions`, `s3_operations`, `cloudfront`, `cloudfront_signed`, `iam_credentials`, `iam_policies`. Ogni valore è l'array restituito dalla singola `Test*Action`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| RUN-FULL-AWS-DIAGNOSTIC-INV-1 | Le chiavi sono sempre queste sette, nello stesso ordine, e ognuna contiene il risultato della propria Action. | — (non dimostrato) |

### Effetti collaterali

- Chiamate AWS reali in sequenza: `TestS3FileOperationsAction` scrive, legge ed elimina un oggetto `test-file-<timestamp>.txt` nel bucket configurato; `TestIamCredentialsAction` chiama STS; le altre fanno solo letture (HEAD, list).
- Nessuna transazione, nessun evento, nessuna coda.

### Errori

- Gli `AwsException` sono assorbiti dalle singole Action. Altre eccezioni (es. errori di configurazione del client) si propagano e interrompono l'intera diagnostica.

### Non fa

- Non ha guardie: esegue la scrittura di test anche sul bucket di produzione se la configurazione lo punta lì.
- Non ha cache né timeout proprio.

### Prove

- `RUN-FULL-AWS-DIAGNOSTIC-INV-1`: nessuno.

<a id="run-s3-save-test-action-d8e24db5ee"></a>

## RunS3SaveTestAction

Fonte `contracts/run-s3-save-test-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — RunS3SaveTestAction"
action: "Modules\Media\Actions\Diagnostic\S3\RunS3SaveTestAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "RunS3SaveTestAction diagnostica salvataggio S3 file test URL CloudFront temporaneo allegato"
~~~

</details>

Salva un file di prova sul disco `s3`, genera URL CloudFront e temporanei, poi cancella il file di prova. Codice: `app/Actions/Diagnostic/S3/RunS3SaveTestAction.php:12-56`.

### Input

- `?string $attachmentPath`: percorso di un allegato da includere nel test; `null` o vuoto lo salta.
- `string $testFilePrefix = 'test-upload-'`: prefisso del file di prova (il nome aggiunge `time()` e `.txt`).

### Output

- `array`: `test_file` con `path`, `cloudfront_url` (5 min), `temporary_url` (5 min); `uploaded_file` a `null` oppure con gli stessi campi per l'allegato (30 min).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| RUN-S3-SAVE-TEST-INV-1 | Il file di prova è cancellato al termine del flusso normale. | — (non dimostrato) |
| RUN-S3-SAVE-TEST-INV-2 | `uploaded_file` è valorizzato solo se `$attachmentPath` non è vuoto. | — (non dimostrato) |

### Effetti collaterali

- Scrittura S3 (`put`) del file di prova, poi `delete`. L'esito di `put` e `delete` non viene verificato.
- Nessuna transazione. Se un'eccezione cade tra `put` e `delete`, il file di prova resta nel bucket.

### Errori

- Nessuno gestito: le eccezioni di S3 e della firma CloudFront si propagano.

### Non fa

- Non verifica che gli URL siano raggiungibili (nessuna richiesta HTTP).
- Non controlla che l'allegato esista sul disco.

### Prove

- `RUN-S3-SAVE-TEST-INV-1`: nessuno.
- `RUN-S3-SAVE-TEST-INV-2`: nessuno.

<a id="test-bucket-permissions-action-ed6c741563"></a>

## TestBucketPermissionsAction

Fonte `contracts/test-bucket-permissions-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — TestBucketPermissionsAction"
action: "Modules\Media\Actions\Diagnostic\S3\TestBucketPermissionsAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "TestBucketPermissionsAction diagnostica permessi bucket S3 list put get delete oggetto test"
~~~

</details>

Prova in sequenza i permessi del bucket: list, put, get, delete di un oggetto di prova. Codice: `app/Actions/Diagnostic/S3/TestBucketPermissionsAction.php:13-118`.

Chiamante: `Filament/Clusters/Test/Pages/S3Test.php:407`.

### Input

- `string $testKeyPrefix = 'test-permissions-'`: prefisso della chiave di prova (aggiunge `time()` e `.txt`).

### Output

- `array`: `title` (`🔒 S3 Permissions`), `status`, `data` con `ListBucket`, `PutObject`, `GetObject`, `DeleteObject` (✅ OK o ❌ codice). Se la put fallisce, get e delete sono `Skipped`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEST-BUCKET-PERMISSIONS-INV-1 | Se nessuna eccezione esce, lo `status` è sempre `success`, anche quando una probe fallisce: `success` indica solo che la diagnostica è stata completata. | — (non dimostrato) |
| TEST-BUCKET-PERMISSIONS-INV-2 | Se la put fallisce, get e delete non vengono provate. | — (non dimostrato) |

### Effetti collaterali

- Scrive un oggetto reale (`ACL private`) nel bucket, poi prova get e delete. Se la delete fallisce l'oggetto resta.

### Errori

- Qualsiasi `Exception` è catturata e restituita come `status=error` con il messaggio in `data.Error`.

### Non fa

- Non legge policy o IAM: prova solo le operazioni.
- Duplica la logica di `Aws/TestS3PermissionsAction` e `Aws/TestS3FileOperationsAction` con un'altra forma di output.

### Prove

- `TEST-BUCKET-PERMISSIONS-INV-1`: nessuno.
- `TEST-BUCKET-PERMISSIONS-INV-2`: nessuno.

<a id="test-cloud-front-config-action-eae44023a8"></a>

## TestCloudFrontConfigAction

Fonte `contracts/test-cloud-front-config-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — TestCloudFrontConfigAction"
action: "Modules\Media\Actions\Diagnostic\Aws\TestCloudFrontConfigAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "TestCloudFrontConfigAction diagnostica configurazione CloudFront base url key pair"
~~~

</details>

Mostra i valori CloudFront letti dalla config, senza verificarli. Codice: `app/Actions/Diagnostic/Aws/TestCloudFrontConfigAction.php:10-44`.

### Input

- Nessuno. Legge `filesystems.cloudfront.url` e `filesystems.cloudfront.key_pair_id`.

### Output

- `array`: `status` (`success` o `error`), `message`, `details` con `Base URL` e `Key Pair ID`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEST-CLOUD-FRONT-CONFIG-INV-1 | Il percorso `success` è l'unico eseguito: nessun controllo sui valori, quindi risponde `success` anche con valori `null`. | — (non dimostrato) |
| TEST-CLOUD-FRONT-CONFIG-INV-2 | Il ramo `error` (`catch Exception`) è irraggiungibile: `config()` non lancia eccezioni. | — (non dimostrato) |

### Effetti collaterali

- Nessuno.

### Errori

- Nessuno dichiarato. Il ramo di errore non è raggiungibile.

### Non fa

- Non verifica che le chiavi siano valorizzate: con la config attuale (`filesystems.cloudfront` non definito) risponde `success` con valori `null`.

### Prove

- `TEST-CLOUD-FRONT-CONFIG-INV-1`: nessuno.
- `TEST-CLOUD-FRONT-CONFIG-INV-2`: nessuno.

<a id="test-cloud-front-connection-action-facadbaf50"></a>

## TestCloudFrontConnectionAction

Fonte `contracts/test-cloud-front-connection-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — TestCloudFrontConnectionAction"
action: "Modules\Media\Actions\Diagnostic\S3\TestCloudFrontConnectionAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "TestCloudFrontConnectionAction diagnostica connessione CloudFront URL firmato configurazione incompleta"
~~~

</details>

Controlla che la config CloudFront sia completa e genera un URL firmato di prova. Codice: `app/Actions/Diagnostic/S3/TestCloudFrontConnectionAction.php:11-83`.

### Input

- `string $testFile = 'test-file.txt'`: chiave usata per il URL di prova.

### Output

- Config incompleta: `status=error`, `Configuration = ❌ Incomplete`, `Missing` con i nomi dei valori assenti.
- Config completa e firma riuscita: `status=success`, `Sample URL` (primi 100 caratteri + `...`).
- Eccezione: `status=error` con `Error`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEST-CLOUD-FRONT-CONNECTION-INV-1 | Senza `base_url`, `key_pair_id` o chiave privata non viene tentata nessuna firma. | — (non dimostrato) |
| TEST-CLOUD-FRONT-CONNECTION-INV-2 | Con config completa l'URL di prova è generato da `GetCloudFrontSignedUrlAction` con scadenza 5 minuti. | — (non dimostrato) |

### Effetti collaterali

- Nessuno: la firma è locale, nessuna richiesta HTTP a CloudFront.

### Errori

- Eccezioni catturate e restituite come `status=error`.

### Non fa

- Non apre alcuna connessione a CloudFront: l'URL non viene richiesto.
- Limite noto: con `services.cloudfront` non definito in `config/` risponde sempre «❌ Incomplete».

### Prove

- `TEST-CLOUD-FRONT-CONNECTION-INV-1`: nessuno.
- `TEST-CLOUD-FRONT-CONNECTION-INV-2`: nessuno.

<a id="test-cloud-front-signed-urls-action-d60eccc07a"></a>

## TestCloudFrontSignedUrlsAction

Fonte `contracts/test-cloud-front-signed-urls-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — TestCloudFrontSignedUrlsAction"
action: "Modules\Media\Actions\Diagnostic\Aws\TestCloudFrontSignedUrlsAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "TestCloudFrontSignedUrlsAction diagnostica URL firmati CloudFront chiave privata configurazione"
~~~

</details>

Controlla che siano presenti URL base, key pair e chiave privata CloudFront. Non firma alcun URL. Codice: `app/Actions/Diagnostic/Aws/TestCloudFrontSignedUrlsAction.php:10-53`.

### Input

- Nessuno. Legge `filesystems.cloudfront.{private_key,key_pair_id,url}`.

### Output

- `array`: `status`, `message`, `details`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEST-CLOUD-FRONT-SIGNED-URLS-INV-1 | `success` solo se i tre valori sono truthy; altrimenti `error` con messaggio «Missing CloudFront configuration» (eccezione interna, catturata). | — (non dimostrato) |
| TEST-CLOUD-FRONT-SIGNED-URLS-INV-2 | La chiave privata non viene letta né validata: il dettaglio è la stringa fissa `Configured`. | — (non dimostrato) |

### Effetti collaterali

- Nessuno.

### Errori

- Eccezioni catturate e restituite come `status=error`.

### Non fa

- Nonostante il nome, non genera né verifica un URL firmato.
- Legge `filesystems.cloudfront`, che non è definito: il risultato è sempre `error` con la configurazione attuale. `services.cloudfront` (letta da `CloudFrontData`) non e' definito in `config/` (`grep -rIli cloudfront config Modules/*/config` senza risultati).

### Prove

- `TEST-CLOUD-FRONT-SIGNED-URLS-INV-1`: nessuno.
- `TEST-CLOUD-FRONT-SIGNED-URLS-INV-2`: nessuno.

<a id="test-connection-details-action-6035ce829f"></a>

## TestConnectionDetailsAction

Fonte `contracts/test-connection-details-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — TestConnectionDetailsAction"
action: "Modules\Media\Actions\Diagnostic\S3\TestConnectionDetailsAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "TestConnectionDetailsAction diagnostica connessione S3 region bucket getBucketLocation mismatch"
~~~

</details>

Verifica il bucket con `headBucket`, legge la sua region con `getBucketLocation` e la confronta con la config. Codice: `app/Actions/Diagnostic/S3/TestConnectionDetailsAction.php:12-59`.

### Input

- Nessuno. Usa `CreateFilesystemS3ClientAction`.

### Output

- Successo: `status=success`, `data` con `Bucket Accessible`, `Bucket Region`, `Config Region`, `Region Match` (✅ o ⚠️).
- `AwsException`: `status=error` con `Error Code`, `Message`, `Solution`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEST-CONNECTION-DETAILS-INV-1 | Una `LocationConstraint` vuota è letta come `us-east-1`. | — (non dimostrato) |
| TEST-CONNECTION-DETAILS-INV-2 | Un mismatch di region non cambia lo `status`: resta `success` con l'avviso nel `Region Match`. | — (non dimostrato) |

### Effetti collaterali

- Due richieste di sola lettura (`headBucket`, `getBucketLocation`).

### Errori

- `AwsException` convertito in `status=error`.

### Non fa

- Non confronta le credenziali né le policy.

### Prove

- `TEST-CONNECTION-DETAILS-INV-1`: nessuno.
- `TEST-CONNECTION-DETAILS-INV-2`: nessuno.

<a id="test-credentials-action-536f2c9d61"></a>

## TestCredentialsAction

Fonte `contracts/test-credentials-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — TestCredentialsAction"
action: "Modules\Media\Actions\Diagnostic\S3\TestCredentialsAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "TestCredentialsAction diagnostica credenziali AWS STS account ARN valide"
~~~

</details>

Verifica le credenziali con STS `GetCallerIdentity` e restituisce account e ARN. Codice: `app/Actions/Diagnostic/S3/TestCredentialsAction.php:11-49`.

### Input

- Nessuno. Usa `CreateFilesystemStsClientAction`.

### Output

- Successo: `status=success`, `data` con `Valid = ✅ Yes`, `Account ID`, `User ARN`.
- `AwsException`: `status=error`, `data` con `Valid = ❌ No`, `Error` (codice), `Message`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEST-CREDENTIALS-INV-1 | Una risposta valida produce `success` con account e ARN. | — (non dimostrato) |
| TEST-CREDENTIALS-INV-2 | `AwsException` diventa `status=error`. | — (non dimostrato) |

### Effetti collaterali

- Una chiamata STS di sola lettura.

### Errori

- `AwsException` convertito in array di errore. Altre eccezioni si propagano.

### Non fa

- Non verifica le policy.
- Accede a `$result['Account']` e `$result['Arn']` senza fallback (a differenza di `Aws/TestIamCredentialsAction`): una risposta senza quelle chiavi produce un avviso PHP.

### Prove

- `TEST-CREDENTIALS-INV-1`: nessuno.
- `TEST-CREDENTIALS-INV-2`: nessuno.

<a id="test-file-upload-download-action-8d43478d0c"></a>

## TestFileUploadDownloadAction

Fonte `contracts/test-file-upload-download-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — TestFileUploadDownloadAction"
action: "Modules\Media\Actions\Diagnostic\S3\TestFileUploadDownloadAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "TestFileUploadDownloadAction diagnostica upload download confronto contenuto S3 file temporaneo locale"
~~~

</details>

Prova upload, download, confronto del contenuto, esistenza e dimensione di un file su S3. Codice: `app/Actions/Diagnostic/S3/TestFileUploadDownloadAction.php:14-88`.

### Input

- Nessuno. Il file è `test-file-<time()>.txt` con un contenuto fisso.

### Output

- Successo: `status=success`, `details` con `file_uploaded`, `file_downloaded`, `content_verified`, `file_exists_check`, `file_size`, `cleanup_completed`, `test_file`.
- Errore: `status=error` con `message` e `details` (per le eccezioni: classe, file e riga).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEST-FILE-UPLOAD-DOWNLOAD-INV-1 | Il successo richiede che il contenuto scaricato sia identico a quello caricato. | — (non dimostrato) |
| TEST-FILE-UPLOAD-DOWNLOAD-INV-2 | Se `put` restituisce falso l'Action risponde con errore senza leggere. | — (non dimostrato) |

### Effetti collaterali

- Scrive un file temporaneo locale in `sys_get_temp_dir()`.
- Su S3: `put`, `get`, `exists`, `size`, `delete` del file di prova.

### Errori

- Eccezioni catturate e restituite come `status=error`.

### Non fa

- `cleanup_completed` è sempre `true`: il risultato di `delete` su S3 non viene verificato.
- Il file locale non viene rimosso quando `put` fallisce o quando cade un'eccezione prima di `unlink`.

### Prove

- `TEST-FILE-UPLOAD-DOWNLOAD-INV-1`: nessuno.
- `TEST-FILE-UPLOAD-DOWNLOAD-INV-2`: nessuno.

<a id="test-iam-credentials-action-3b3e7d9968"></a>

## TestIamCredentialsAction

Fonte `contracts/test-iam-credentials-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — TestIamCredentialsAction"
action: "Modules\Media\Actions\Diagnostic\Aws\TestIamCredentialsAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "TestIamCredentialsAction diagnostica credenziali IAM STS getCallerIdentity account ARN"
~~~

</details>

Verifica le credenziali chiamando STS `GetCallerIdentity`. Codice: `app/Actions/Diagnostic/Aws/TestIamCredentialsAction.php:10-49`.

### Input

- Nessuno. Usa `CreateFilesystemStsClientAction`.

### Output

- Successo: `status=success`, `details` con `Account`, `ARN`, `User ID` (`Unknown` se assenti).
- `AwsException`: `status=error`, `message` = `IAM credentials error: <codice>`, `details` con `Error` e `Solution` fissa.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEST-IAM-CREDENTIALS-INV-1 | Una risposta STS valida produce `success` con i tre campi identità. | — (non dimostrato) |
| TEST-IAM-CREDENTIALS-INV-2 | `AwsException` non esce dall'Action: diventa `status=error`. | — (non dimostrato) |

### Effetti collaterali

- Una chiamata di rete STS `GetCallerIdentity` (sola lettura).

### Errori

- `AwsException` convertito in array di errore. Altre eccezioni si propagano.

### Non fa

- Non verifica le policy IAM (lo fa `TestIamPoliciesAction`, con S3).
- Duplica la chiamata STS di `Diagnostic/S3/TestCredentialsAction` con una forma di output diversa.

### Prove

- `TEST-IAM-CREDENTIALS-INV-1`: nessuno.
- `TEST-IAM-CREDENTIALS-INV-2`: nessuno.

<a id="test-iam-policies-action-b830edd5bc"></a>

## TestIamPoliciesAction

Fonte `contracts/test-iam-policies-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — TestIamPoliciesAction"
action: "Modules\Media\Actions\Diagnostic\Aws\TestIamPoliciesAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "TestIamPoliciesAction diagnostica policy IAM accesso S3 headBucket listObjects"
~~~

</details>

Verifica indirettamente le policy IAM provando `headBucket` e `listObjectsV2` sul bucket. Codice: `app/Actions/Diagnostic/Aws/TestIamPoliciesAction.php:10-53`.

### Input

- Nessuno. Usa `CreateFilesystemS3ClientAction` (client e bucket).

### Output

- Successo: `status=success` con `S3 Access`, `List Objects`, `Bucket Access` sempre `OK`.
- `AwsException`: `status=error`, `message` = `IAM policies error: <codice>`, `Solution` fissa.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEST-IAM-POLICIES-INV-1 | Il successo richiede entrambe le chiamate (HEAD bucket e list con `MaxKeys=1`) senza eccezioni. | — (non dimostrato) |

### Effetti collaterali

- Due richieste di sola lettura ad AWS S3.

### Errori

- `AwsException` convertito in `status=error`.

### Non fa

- Non legge alcuna policy IAM: il nome è fuorviante, la verifica è solo operativa.
- I dettagli di successo sono costanti, non risultati di una verifica separata.

### Prove

- `TEST-IAM-POLICIES-INV-1`: nessuno.

<a id="test-s3-connection-action-8ad477aeed"></a>

## TestS3ConnectionAction

Fonte `contracts/test-s3-connection-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — TestS3ConnectionAction"
action: "Modules\Media\Actions\Diagnostic\Aws\TestS3ConnectionAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "TestS3ConnectionAction diagnostica connessione S3 headBucket bucket soluzione errore"
~~~

</details>

Verifica la raggiungibilità del bucket con `headBucket`. Codice: `app/Actions/Diagnostic/Aws/TestS3ConnectionAction.php:10-51`.

### Input

- Nessuno. Usa `CreateFilesystemS3ClientAction`.

### Output

- Successo: `status=success`, `message` fisso, `details` con `Bucket` e `Region` (dalla config).
- `AwsException`: `status=error`, `message` = solo il codice AWS (non il prefisso usato dalle altre diagnostiche), `details` con `Error` e `Solution` (da `GetAwsS3ErrorSolutionAction`).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEST-S3-CONNECTION-INV-1 | Il successo dipende solo da `headBucket` riuscito. | — (non dimostrato) |
| TEST-S3-CONNECTION-INV-2 | `AwsException` diventa `status=error`; il messaggio è il solo codice (o `UnknownError`). | — (non dimostrato) |

### Effetti collaterali

- Una richiesta HEAD di sola lettura.

### Errori

- `AwsException` convertito in array di errore.

### Non fa

- Non verifica permessi di lista o scrittura, né la region reale del bucket (lo fa `Diagnostic/S3/TestConnectionDetailsAction`).

### Prove

- `TEST-S3-CONNECTION-INV-1`: nessuno.
- `TEST-S3-CONNECTION-INV-2`: nessuno.

<a id="test-s3-file-operations-action-f38b4dbe88"></a>

## TestS3FileOperationsAction

Fonte `contracts/test-s3-file-operations-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — TestS3FileOperationsAction"
action: "Modules\Media\Actions\Diagnostic\Aws\TestS3FileOperationsAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "TestS3FileOperationsAction diagnostica upload download delete oggetto test S3 bucket"
~~~

</details>

Prova su S3 un ciclo completo: scrittura di un file di test, lettura, cancellazione. Codice: `app/Actions/Diagnostic/Aws/TestS3FileOperationsAction.php:10-63`.

### Input

- Nessuno. Il nome del file è `test-file-<timestamp>.txt`, il contenuto una stringa fissa.

### Output

- Successo: `status=success` con `Upload`, `Download`, `Delete` sempre `OK` e il nome del file di test.
- `AwsException`: `status=error`, `message` = `S3 file operations error: <codice>`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEST-S3-FILE-OPERATIONS-INV-1 | Il successo richiede `putObject`, `getObject` e `deleteObject` senza eccezioni. | — (non dimostrato) |
| TEST-S3-FILE-OPERATIONS-INV-2 | Il contenuto letto non viene confrontato con quello scritto. | — (non dimostrato) |

### Effetti collaterali

- Scrive, legge ed elimina un oggetto nel bucket configurato. Nessun `try/finally`: se `getObject` o `deleteObject` falliscono dopo la scrittura, l'oggetto di test resta nel bucket.

### Errori

- `AwsException` convertito in array di errore.

### Non fa

- Non pulisce il file residuo in caso di errore parziale.
- Non valida il contenuto letto.

### Prove

- `TEST-S3-FILE-OPERATIONS-INV-1`: nessuno.
- `TEST-S3-FILE-OPERATIONS-INV-2`: nessuno.

<a id="test-s3-permissions-action-edc8574422"></a>

## TestS3PermissionsAction

Fonte `contracts/test-s3-permissions-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — TestS3PermissionsAction"
action: "Modules\Media\Actions\Diagnostic\Aws\TestS3PermissionsAction"
module: Media
status: accepted
created: 2026-11-24
updated: 2026-11-26
qmd: "TestS3PermissionsAction diagnostica permessi S3 listObjectsV2 bucket soluzione"
~~~

</details>

Verifica il permesso di listare il bucket con `listObjectsV2` (`MaxKeys=1`). Codice: `app/Actions/Diagnostic/Aws/TestS3PermissionsAction.php:10-51`.

### Input

- Nessuno. Usa `CreateFilesystemS3ClientAction`.

### Output

- Successo: `status=success`, `details` con `ListObjects=OK` e `Bucket`.
- `AwsException`: `status=error`, `message` = `S3 permissions error: <codice>`, `Solution` da `GetAwsS3ErrorSolutionAction`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| TEST-S3-PERMISSIONS-INV-1 | Il successo dipende solo da `listObjectsV2` riuscito. | — (non dimostrato) |

### Effetti collaterali

- Una richiesta di sola lettura.

### Errori

- `AwsException` convertito in array di errore.

### Non fa

- Non prova scrittura né cancellazione (lo fa `TestS3FileOperationsAction`).
- Duplica la logica di `Diagnostic/S3/TestBucketPermissionsAction` con un'altra forma di output.

### Prove

- `TEST-S3-PERMISSIONS-INV-1`: nessuno.
