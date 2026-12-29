---
title: "Media · Prodotto e roadmap"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, media, prodotto-e-roadmap]
qmd: "Media Prodotto e roadmap"
---

# Media · Prodotto e roadmap

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Boost Skill Fix Summary - Media Module](#boost-skill-fix-summary-variante-del-modulo-d7a04c4f62) · `bmad/boost-skill-fix-summary-variante-del-modulo.md` · stato active
- [Piano di miglioramento — Media](#piano-miglioramento-de30e1ee26) · `bmad/piano-miglioramento.md` · stato review
- [Topic sprint-planning](#sprint-planning-5e86f76dfa) · `wiki/topics/sprint-planning.md` · stato active

<a id="boost-skill-fix-summary-variante-del-modulo-d7a04c4f62"></a>

## Boost Skill Fix Summary - Media Module

Fonte `bmad/boost-skill-fix-summary-variante-del-modulo.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Boost Skill Fix Summary - Media Module"
document_type: story
qmd: "media bmad boost skill fix summary md"
bmad_id: MEDIA-boost_skill_fix_summary
domain: media-module
version: 1.0.0
status: active
tags: [media, docs]
created: 2026-10-06
updated: 2026-10-06
~~~

</details>

> **Variante arrivata con la sincronizzazione del modulo, non riconciliata.** Collide per maiuscole con `boost-skill-fix-summary.md` (stessa cartella) e il contenuto e' diverso, quindi non e' stata fusa: rinominata, nulla e' stato perso. Chi cura il modulo decide cosa tenere (story 1810, voce 1206).

**Date**: 2026-03-02  
**Module**: Media (Media File Management)

#### Issue Overview

The Media module was unable to function due to missing Laravel framework dependencies.

#### Root Cause

Missing Laravel framework dependencies prevented media file operations.

#### Impact on Media Module

The Media module couldn't:
- Upload files
- Generate thumbnails
- Serve media
- Manage media collections
- Integrate with other modules

#### Solution Applied

See `/docs/BOOST_SKILL_SOLUTION_PLAN.md` for complete solution details.

#### Dependencies Restored

Critical dependencies for Media module:
- `laravel/framework: ^12.0` - Core Laravel
- Filesystem services
- Storage services

#### Media Module Status

✅ **Restored functionality**:
- File uploads
- Thumbnail generation
- Media serving
- Collection management
- Module integration

#### Related Documentation

- `/docs/BOOST_SKILL_INSTALLATION_ERROR.md` - Issue analysis
- `/docs/BOOST_SKILL_SOLUTION_PLAN.md` - Solution plan

#### Lessons Learned

1. **Media operations require Laravel services**
   - Filesystem needs framework
   - Storage needs config
   - Cannot operate in isolation


<a id="piano-miglioramento-de30e1ee26"></a>

## Piano di miglioramento — Media

Fonte `bmad/piano-miglioramento.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Piano di miglioramento — Media"
type: plan
status: review
updated: 2026-11-16
module: Media
qmd: "piano miglioramento Media P0 P1 P2 BMAD guard diagnostica prunable cast id cancellazione logica codice morto sequenza criteri"
related:
  - ./audits/media-audit.md
  - ./epics.md
  - ./decision-log.md
~~~

</details>

Derivato dall'[audit profondo](file-e-conversioni.md#media-audit-1fd2895c2f). Epic e AC: [epics.md](../reference/raccolta-storie-e-requisiti.md#epics-b7fd8ae987). Nessun P0 dimostrato.

#### P1 (ordine consigliato)

1. **E1** — `SuperAdminOnlyTrait` su `AwsTest`/`S3Test` (D-4): chiude la superficie più esposta con una riga per pagina.
2. **E2** — `TemporaryUpload::prunable()` (D-1): oggi `model:prune` solleva eccezione.
3. **E3** — `Media::id` coerente con lo schema (D-2): sblocca i 14 test pending.
4. **E4** — allegati-prova non cancellabili (D-3): serve decisione del committente.
5. **E5** — `StreamVideoAction`/`ConvertController`/Request S3: cancellare o cablare con policy (D-5).
6. Docs: gap-fill fatto (architecture, decision-log, epics, purpose); restano 31 `.md` con nome non conforme.

#### P2

1. Stringhe letterali in `AwsTest` e `ConvertAction` → `lang/it`.
2. 2 `@phpstan-ignore` → correggere il tipo.
3. Junk: `BaseModel.php.backup-…`, `SvgExistsAction.to_xot`, `Commands/_components.json`; `print_r` in `ConvertVideoCommand`.
4. `TemporaryUpload::$guarded = []` → `$fillable` esplicito.
5. Action senza caller: `ConvertVideoAction`, `ConvertVideoByConvertDataAction`, `AttachMediaAction`.
6. 5 file «coverage» e 2 `->todo()` → test di comportamento.
7. Docs BMAD/ECC storici: deduplicare; frontmatter YAML + `qmd` su ogni `.md` attivo.
8. Profiling N+1 sulle tabelle Filament; i18n con zero label hardcoded.

#### Sequenza e gate

1. Story disgiunte + lock (`bashscripts/lock/`).
2. PHPStan `Modules/Media` = 0.
3. Pest mirato su scratch DB: nessun `migrate:fresh`/`RefreshDatabase`/`--force`.
4. Aggiornare [ECC](../reference/raccolta-funzionalita.md#00-index-747cd20276) e `qmd update`.

#### Criteri di completamento

- [ ] Utente senza ruolo → 403 su `AwsTest`/`S3Test` (Pest)
- [ ] `model:prune --pretend --model=TemporaryUpload` senza eccezioni
- [ ] `Modules/Media/tests/Unit/Models` → 0 fail
- [ ] D-3 decisa e attuata
- [ ] PHPStan `Modules/Media` = 0
- [ ] Pest osservabile o skip motivato
- [ ] ECC `00-index` aggiornato con gli esiti


<a id="sprint-planning-5e86f76dfa"></a>

## Topic sprint-planning

Fonte `wiki/topics/sprint-planning.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic sprint-planning"
type: digest
status: active
qmd: "digest ceiling 100 sprint-planning"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `sprint-planning`).

#### Media Module - Sprint Planning

_Fonte: `sprint-planning-2.md`_

### Media Module - Sprint Planning

**Module:** Media  
**Sprint:** Sprint 1 (March 12-25, 2026)  
**Version:** 1.0.0

---

#### Sprint Goal

Implement core media upload and storage system with basic transformations.

**Success Criteria:**
- ✅ File upload working
- ✅ Cloud storage integration
- ✅ Basic image transformations
- ✅ Media library UI
- ✅ Test coverage >80%

---

#### Sprint Backlog

##### User Stories

| ID | Story | Points |
|----|-------|--------|
| MEDIA-101 | Upload system | 8 |
| MEDIA-102 | Storage integration | 5 |
| MEDIA-103 | Image transformations | 5 |

#### Media - Sprint Planning Meeting

_Fonte: `sprint-planning-meeting.md`_

### Media - Sprint Planning Meeting

> Documento operativo per sprint planning. Modulo.
> Preparazione stimata: 63%.

#### Obiettivo sprint

Spostare **Media** in avanti sui gap P0/P1 piu' vicini al valore, evitando lavoro decorativo o non verificabile.

#### Input richiesti

- [PRD](../topics/prd.md)
- [Product Roadmap](../reference/raccolta-storie-e-requisiti.md#product-roadmap-9f2205f37a)
- issue e discussion aperte
- quality gates del componente

#### Proposta agenda

1. Stato attuale e percentuali
2. Gap bloccanti
3. Decisioni di scope
4. Task candidati per sprint
5. Rischi e dipendenze
6. Definizione di done

#### Candidate stories

- chiusura gap P0
- aggiornamento test e smoke test
- riallineamento docs e backlog

#### Sprint Planning: Media Module

_Fonte: `sprint-planning.md`_

### Sprint Planning: Media Module
### Media Module - Sprint Planning

**Module:** Media  
**Sprint:** Sprint 1 (March 12-25, 2026)  
**Version:** 1.0.0

---

#### Sprint Goal

Implement core media upload and storage system with basic transformations.

**Success Criteria:**
- ✅ File upload working
- ✅ Cloud storage integration
- ✅ Basic image transformations
- ✅ Media library UI
- ✅ Test coverage >80%

---

#### Sprint Backlog

##### User Stories

| ID | Story | Points |
|----|-------|--------|
| MEDIA-101 | Upload system | 8 |
| MEDIA-102 | Storage integration | 5 |
