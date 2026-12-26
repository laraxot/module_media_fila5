# Firma leggera documenti in Media (AF-8.10)

Documenti e firma stanno in Media, mai modulo Document separato.

Storia: il top5 (media 351a759) ha portato `SignatureStatusEnum`
e gateway fail-closed dichiarando il **modello firma mancante**.
Questo lotto (top6 A) crea il modello vero dentro Media:

- `Modules\Media\Models\DocumentSignature` — prototipo staging
  locale migration-iter7 (`Signature`/`Document`): extends
  `BaseModel` Media (`XotBaseModel`, connection `media`),
  `HasUuids`, fillable esplicito, cast `status` a
  `SignatureStatusEnum`, `signed_at` datetime, scope `forTeam()`.
- Migration additiva `create_document_signatures_table`
  (prototipo `XotBaseMigration` iter7): `team_id`,
  `document_id` stringa senza FK, `signer_name`,
  `document_hash` char(64), `status` default `pending`,
  `gateway_idempotency_key` unica nullable, `signed_at`,
  timestamps, indici `(team_id, document_id)` e
  `(team_id, status)`.
- `DocumentSignatureFactory` (prototipo factory iter7,
  aggancio `newFactory()` nel modello).
- Test Pest scritti, **non eseguiti**: idempotenza gateway,
  conflitto hash, isolamento tenant, factory.

Gateway: `Record/GetDocumentSignatureGatewayAction` trovano ora
il modello come primo candidato, ma **resta spento finché env e
boot non sono provati** (modulo montato, migration applicata,
connection `media` configurata, Pest verde). Da allineare al
collaudo: transazione e `Schema::hasColumn` del gateway usano la
connection di default; se `media` è un database separato vanno
portati sulla connection del modello, altrimenti fail-closed
(sicuro, ma spento).

Firma leggera = nome, data/ora, hash del contenuto approvato.
Non è FEA/FEQ, nessun valore legale promesso: per quello serve
provider qualificato e decisione esplicita.

— Rat-Man 🐀
