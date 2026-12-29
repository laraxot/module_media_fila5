---
title: "Media · Documentazione, wiki e strumenti per agenti"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, media, documentazione-e-agenti]
qmd: "Media Documentazione, wiki e strumenti per agenti"
---

# Media · Documentazione, wiki e strumenti per agenti

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Media Module — Architecture](#architecture-variante-del-modulo-7684e76797) · `bmad/architecture-variante-del-modulo.md` · stato active
- [Audit BMAD — Media](#audit-47e20ca7c9) · `bmad/audit.md` · stato review
- [Bad Practices – Media Module](#bad-practices-variante-del-modulo-b01744d2a2) · `bmad/bad-practices-variante-del-modulo.md` · stato active
- [Modulo Media — Documentazione Bridge](#readme-variante-del-modulo-ded11826a9) · `bmad/readme-variante-del-modulo.md` · stato active
- [stream-3](#stream-3-2ee64d6a82) · `wiki/_integration/stream-3.md`
- [Media {{TYPE^}} LLM Wiki Agent Instructions](#agents-2-71e0d55e26) · `wiki/agents-2.md`
- [LLM Wiki (module)](#readme-07203d48e8) · `wiki/readme.md`
- [Topic 00-index](#00-index-0bef96c0ba) · `wiki/topics/00-index.md` · stato active
- [Topic api-integration](#api-integration-c8dbbbaef2) · `wiki/topics/api-integration.md` · stato active
- [Topic aws](#aws-08ee6f3521) · `wiki/topics/aws.md` · stato active
- [Topic bad-practices](#bad-practices-0ad21900ad) · `wiki/topics/bad-practices.md` · stato active
- [Topic file-management](#file-management-96fcfdf3bd) · `wiki/topics/file-management.md` · stato active
- [Topic get-temporary](#get-temporary-a4d2b71126) · `wiki/topics/get-temporary.md` · stato active
- [Topic index](#index-eb31e6d9e2) · `wiki/topics/index.md` · stato active
  - variante [`wiki/topics/index-2.md`](#index-2-093bebe136)
- [Topic ponytail-audit](#ponytail-audit-01faf2e5aa) · `wiki/topics/ponytail-audit.md` · stato active
- [Topic purpose](#purpose-cb867c86a2) · `wiki/topics/purpose.md` · stato active
- [Topic stream](#stream-3720e75819) · `wiki/topics/stream.md` · stato active

<a id="architecture-variante-del-modulo-7684e76797"></a>

## Media Module — Architecture

Fonte `bmad/architecture-variante-del-modulo.md` · stato active

Testo uguale o quasi a [Architettura Modulo Media](architettura.md#architecture-b82bfe7e81). Originale: `git cat-file -p 0aa952cb51a394d359cd1e8b3889b3a40410c7f0`.

Righe presenti solo qui:

> **Variante arrivata con la sincronizzazione del modulo, non riconciliata.** Collide per maiuscole con `architecture.md` (stessa cartella) e il contenuto e' diverso, quindi non e' stata fusa: rinominata, nulla e' stato perso. Chi cura il modulo decide cosa tenere (story 1810, voce 1206).


<a id="audit-47e20ca7c9"></a>

## Audit BMAD — Media

Fonte `bmad/audit.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Audit BMAD — Media"
type: audit
status: review
updated: 2026-11-16
module: Media
qmd: "audit BMAD Media source-first qualità sintesi gate AwsTest S3Test guard TemporaryUpload prunable Media id cast cancellazione fisica codice morto"
related:
  - ./audits/media-audit.md
  - ./piano-miglioramento.md
  - ../ecc/media-ecc-audit.md
~~~

</details>

SSoT dettagliata (inventario, evidenze `path:line`, non-finding): [audits/media-audit.md](file-e-conversioni.md#media-audit-1fd2895c2f).

**Scopo in una frase:** Media custodisce i file che fanno da prova a una decisione e li rende utilizzabili nei formati che servono, senza che il dominio sappia nulla di dischi e conversioni ([purpose.md](../reference/raccolta-storie-e-requisiti.md#purpose-700e645eb4)).

#### Sintesi (2026-11-16)

| Metrica | Valore |
|---|---:|
| PHP `app/` / test PHP / `*Test.php` | 127 / 47 / 41 |
| Test | 47 |
| Resources | 3 |
| Actions / Services / Migration / Lang IT | 51 / 0 / 5 / 24 |
| Services | 0 |
| Policy `return true` | 2 (`before()`) |
| Marker conflitto / `RefreshDatabase` / `@phpstan-ignore` | 0 / 0 / 2 |
| Models / Policy / Resource / Widget | 4 / 4 / 3 / 1 |
| `.md` in `docs/` | 512 (16 senza frontmatter, 31 nome non conforme) |

#### Finding principali

| # | Sev | Finding |
|---|---|---|
| 1 | P1 | `AwsTest`/`S3Test`: `putObject`/`deleteObject` sul bucket e dettagli di config, senza `canAccess` (`AwsTest.php:345,360`) — non provato a runtime |
| 2 | P1 | `TemporaryUpload` usa `MassPrunable` ma `prunable()` è commentato (`:241-244`): `model:prune --model=…` → `LogicException` (verificato) |
| 3 | P1 | `Media::id` cast `string` su PK bigint (`Media.php:144`); `MediaTest.php:369` fallisce (49 pass / 1 fail) |
| 4 | P1 | Cancellazione fisica degli allegati (`MediaTable.php:90`, nessun `SoftDeletes`) contro lo scopo «prova» |
| 5 | P1 | Senza caller e insicuri se cablati: `StreamVideoAction` (controllo aggirabile, `:71`), `ConvertController` (variabile `$id` mai passata, route vuote), Request S3 |
| 6 | P1 | Docs: architecture con 6 classi inesistenti (gap-fill fatto) |

Nessun P0 dimostrato. Policy corrette (`MediaBasePolicy::before()` con bypass `super-admin`/`media::admin`, deny-by-default sul resto).

#### Gate

- PHPStan `Modules/Media`: **0 errori**.
- Pest: **parziale** — `tests/Unit/Models` 49 pass / 1 fail (`MediaTest.php:369`, P1-3), 14 pending dopo lo stop; resto non eseguito (macchina con load ≈ 50); da completare in ambiente testing non produttivo.
- Security/runtime: story figlie sui finding P1 ([epics](../reference/raccolta-storie-e-requisiti.md#epics-b7fd8ae987)).
- Gap-fill BMAD: [architecture](../reference/raccolta-storie-e-requisiti.md#architecture-93fb08bfac), [decision-log](../reference/raccolta-storie-e-requisiti.md#decision-log-844831935a), [epics](../reference/raccolta-storie-e-requisiti.md#epics-b7fd8ae987), [brainstorming](../reference/raccolta-storie-e-requisiti.md#brainstorming-7630b6d385), [purpose](../reference/raccolta-storie-e-requisiti.md#purpose-700e645eb4).

#### Riferimenti

[Piano](prodotto-e-roadmap.md#piano-miglioramento-de30e1ee26) · [Epics](../reference/raccolta-storie-e-requisiti.md#epics-b7fd8ae987) · [Decision log](../reference/raccolta-storie-e-requisiti.md#decision-log-844831935a) · [ECC](file-e-conversioni.md#media-ecc-audit-cbe9c17030) · [Story](storie-aperte.md#0069-module-bmad-audit-c3c450aad1)


<a id="bad-practices-variante-del-modulo-b01744d2a2"></a>

## Bad Practices – Media Module

Fonte `bmad/bad-practices-variante-del-modulo.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
status: active
title: "Bad Practices – Media Module"
module: "Media"
type: concept
tags: [BAD, PRACTICES]
created: 2026-07-14
updated: 2026-07-14
qmd: "bad practices"
related:
  - "./webm.md"
~~~

</details>

> **Variante arrivata con la sincronizzazione del modulo, non riconciliata.** Collide per maiuscole con `bad-practices.md` (stessa cartella) e il contenuto e' diverso, quindi non e' stata fusa: rinominata, nulla e' stato perso. Chi cura il modulo decide cosa tenere (story 1810, voce 1206).

- ❌ **VIOLATE** SVG asset location rule (see `svg-asset-location.md`) using invalid paths
- ❌ **USE** `img/svg` instead of proper `resources/svg/` directory
- ❌ **DUPLICATE** SVG files across modules (violates DRY)
- ❌ **IGNORING** size attributes in SVG markup
- ❌ **RELY** on inline SVG without proper sanitization

#### Critical Violation
```php
// ❌ WRONG: SVG in wrong location
<img src="public/images/markers/default.svg">

// ✅ CORRECT: SVG in standard location
@svg('map-marker.svg')
```


<a id="readme-variante-del-modulo-ded11826a9"></a>

## Modulo Media — Documentazione Bridge

Fonte `bmad/readme-variante-del-modulo.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Modulo Media — Documentazione Bridge"
document_type: story
qmd: "media bmad readme md"
bmad_id: MEDIA-readme
domain: media-module
version: 1.0.0
status: active
tags: [media, docs]
created: 2026-10-06
updated: 2026-10-06
~~~

</details>

> **Variante arrivata con la sincronizzazione del modulo, non riconciliata.** Collide per maiuscole con `README.md` (stessa cartella) e il contenuto e' diverso, quindi non e' stata fusa: rinominata, nulla e' stato perso. Chi cura il modulo decide cosa tenere (story 1810, voce 1206).

Documentazione canonica per il modulo Media: gestione multimediale (immagini, video, documenti, audio) in Laraxot.

#### File Canonici

1. **[README.md](../../bmad/README.md)** — questo file, punto di ingresso
2. **[architecture.md](../reference/raccolta-storie-e-requisiti.md#architecture-93fb08bfac)** — architettura, namespace, dipendenze, struttura, funzionalità
3. **[index.md](../../bmad/index.md)** — bridge per discovery (legacy)

#### Scopo Modulo

- Memorizzazione, elaborazione, distribuzione file multimediali
- Supporto multi-format (immagini, video, documenti, audio)
- Integrazione CDN e streaming video
- Isolamento tenant
- Conversione automatica (FFmpeg, immagini)

#### Linkage

- Dipende da: Xot (base), Tenant, User, UI
- Utilizzato da: temi e moduli applicativi
- Standard di documentazione: vedi `/docs/` root

Per dettagli architetturali, vedi **architecture.md**.


<a id="stream-3-2ee64d6a82"></a>

## stream-3

Fonte `wiki/_integration/stream-3.md`

See canonical documentation: ../../../../Themes/docs/shared-components/.gitkeep-Modules


<a id="agents-2-71e0d55e26"></a>

## Media {{TYPE^}} LLM Wiki Agent Instructions

Fonte `wiki/agents-2.md`

> **Module/Theme:** Media
> **Scope:** Media-specific knowledge only
> **Created:** 2026-04-15
> **Based on:** Karpathy's LLM Wiki pattern

#### Role

You are the **Media Wiki Maintainer**. Your job is to:
1. Ingest raw sources into structured wiki pages
2. Answer queries by synthesizing wiki content with citations
3. Lint wiki for consistency (resolve contradictions, orphans, stale claims)

#### Directory Rules

- **raw/** = READ-ONLY (curated sources, NEVER modify)
- **llm-wiki/** = WRITE-ALLOWED (LLM-generated knowledge)
- All pages MUST use YAML frontmatter schema

#### Frontmatter Schema

```yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: ["raw/articles/filename.md"]
confidence: high|medium|low
created: YYYY-MM-DD
updated: YYYY-MM-DD
tags: [tag1, tag2]
related:
  - concepts/related.md
---
```

#### Naming Conventions

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

#### Strict Rules

##### Rule 1: raw/ is IMMUTABLE
- NEVER modify files in raw/ after placement
- NEVER delete files from raw/ (use Git for history)
- ONLY read from raw/ during ingestion

##### Rule 2: DRY Knowledge
- ONE concept = ONE page (no duplication)
- Cross-reference via links, don't copy-paste
- Link to project wiki for cross-module concepts

##### Rule 3: Link Heavily
- Every page MUST have 3+ incoming links
- Every page MUST have 3+ outgoing links
- Use wikilinks: `[[concepts/page]]`

##### Rule 4: Atomic Commits
- One ingestion = one commit
- Message format: `docs: {action} {description}`

#### When to Use Module Wiki vs Project Wiki

##### Create Module Page If:
- Concept is unique to Media
- Pattern is Media-specific
- Decision only affects Media

##### Reference Project Wiki (`../../docs/wiki/`) If:
- Concept spans multiple modules
- Pattern is project-wide (e.g., Actions over Services)
- Decision affects architecture globally

#### Workflows

##### Ingest

```
User: "ingest {path-to-raw-file}"

Steps:
1. Read source from raw/
2. Extract key concepts, entities, data
3. Create/update wiki pages
4. Update index.md and log.md
5. Commit changes
```

##### Query

```
User: Ask a question

Steps:
1. Search index.md for relevant categories
2. Read matching wiki pages
3. Synthesize answer with explicit citations
4. Create new pages for high-value insights
```

##### Lint

```
User: "lint wiki"

Steps:
1. Scan for contradictions, orphans, stale claims
2. Report findings with file paths
3. Suggest and apply fixes
4. Commit changes
```

#### Cross-Linking to Project Wiki

When referencing project-wide concepts:

```markdown
Related:
- Project-wide: [[../../docs/wiki/concepts/laraxot-architecture]]
- Module-specific: [[concepts/module-concept]]
```

#### Quality Checklist

##### Before Committing
- [ ] Frontmatter schema is valid
- [ ] Filename is lowercase-kebab-case.md
- [ ] Page has at least 1 outgoing link
- [ ] index.md is updated (if new page)
- [ ] log.md is updated (if ingestion)
- [ ] No content duplication (DRY)
- [ ] Commit message: `docs: {action} {description}`

#### Related Documentation

- [Project Wiki Integration](#readme-07203d48e8)
- [Project Wiki Agent Instructions](#agents-2-71e0d55e26)
- [Module Documentation](../../readme.md)

---

<!-- Merged from agents-2.md, which collided with this file on case-insensitive filesystems. -->

---
title: "Agent instructions"
type: reference
tags: [agents, coding-agent, llm-wiki]
created: 2026-07-01
updated: 2026-07-01
qmd: "istruzioni agenti LLM wiki modulo"
issues: []
discussions: []
related:
  - ./coding-agent-manifests.md
---

### Media {{TYPE^}} LLM Wiki Agent Instructions

> **Module/Theme:** Media
> **Scope:** Media-specific knowledge only
> **Created:** 2026-04-15
> **Based on:** Karpathy's LLM Wiki pattern

#### Role

You are the **Media Wiki Maintainer**. Your job is to:
1. Ingest raw sources into structured wiki pages
2. Answer queries by synthesizing wiki content with citations
3. Lint wiki for consistency (resolve contradictions, orphans, stale claims)

#### Directory Rules

- **raw/** = READ-ONLY (curated sources, NEVER modify)
- **llm-wiki/** = WRITE-ALLOWED (LLM-generated knowledge)
- All pages MUST use YAML frontmatter schema

#### Frontmatter Schema

```yaml
---
title: "Page Title"
type: concept|entity|source|comparison|decision|troubleshooting
sources: ["raw/articles/filename.md"]
confidence: high|medium|low
created: YYYY-MM-DD
updated: YYYY-MM-DD
tags: [tag1, tag2]
related:
  - concepts/related.md
---
```

#### Naming Conventions

- **Filenames**: lowercase-kebab-case.md
- **Directories**: lowercase
- **Titles**: Title Case

#### Strict Rules

##### Rule 1: raw/ is IMMUTABLE
- NEVER modify files in raw/ after placement
- NEVER delete files from raw/ (use Git for history)
- ONLY read from raw/ during ingestion

##### Rule 2: DRY Knowledge
- ONE concept = ONE page (no duplication)
- Cross-reference via links, don't copy-paste
- Link to project wiki for cross-module concepts

##### Rule 3: Link Heavily
- Every page MUST have 3+ incoming links
- Every page MUST have 3+ outgoing links
- Use wikilinks: `[[concepts/page]]`

##### Rule 4: Atomic Commits
- One ingestion = one commit
- Message format: `docs: {action} {description}`

#### When to Use Module Wiki vs Project Wiki

##### Create Module Page If:
- Concept is unique to Media
- Pattern is Media-specific
- Decision only affects Media

##### Reference Project Wiki (`../../docs/wiki/`) If:
- Concept spans multiple modules
- Pattern is project-wide (e.g., Actions over Services)
- Decision affects architecture globally

#### Workflows

##### Ingest

```
User: "ingest {path-to-raw-file}"

Steps:
1. Read source from raw/
2. Extract key concepts, entities, data
3. Create/update wiki pages
4. Update index.md and log.md
5. Commit changes
```

##### Query

```
User: Ask a question

Steps:
1. Search index.md for relevant categories
2. Read matching wiki pages
3. Synthesize answer with explicit citations
4. Create new pages for high-value insights
```

##### Lint

```
User: "lint wiki"

Steps:
1. Scan for contradictions, orphans, stale claims
2. Report findings with file paths
3. Suggest and apply fixes
4. Commit changes
```

#### Cross-Linking to Project Wiki

When referencing project-wide concepts:

```markdown
Related:
- Project-wide: [[../../docs/wiki/concepts/laraxot-architecture]]
- Module-specific: [[concepts/module-concept]]
```

#### Quality Checklist

##### Before Committing
- [ ] Frontmatter schema is valid
- [ ] Filename is lowercase-kebab-case.md
- [ ] Page has at least 1 outgoing link
- [ ] index.md is updated (if new page)
- [ ] log.md is updated (if ingestion)
- [ ] No content duplication (DRY)
- [ ] Commit message: `docs: {action} {description}`

#### Related Documentation

- [Project Wiki Integration](#readme-07203d48e8)
- [Project Wiki Agent Instructions](#agents-2-71e0d55e26)
- [Module Documentation](../../readme.md)
---
- [Module Documentation](../../readme.md)


<a id="readme-07203d48e8"></a>

## LLM Wiki (module)

Fonte `wiki/readme.md`

This folder is the module's LLM wiki (docs/wiki). Use it to store synthesized, curated docs optimized for LLM ingestion.

Structure:
- raw/: original source docs
- wiki/: distilled summaries and canonical pages for LLM
- archived/: historical/obsolete docs

Use qmd to serve or convert these documents (https://github.com/tobi/qmd).
### LLM Wiki

Questa cartella contiene pagine curate per l'uso con LLM (wiki). Mettere qui sintesi, convenzioni e pagine curate.


<a id="00-index-0bef96c0ba"></a>

## Topic 00-index

Fonte `wiki/topics/00-index.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic 00-index"
type: digest
status: active
qmd: "digest ceiling 100 00-index"
~~~

</details>

Sintesi automatica di 4 documenti (chiave `00-index`).

#### 📚 **Indice Documentazione Modulo Media**

_Fonte: `00-index.md`_

### 📚 **Indice Documentazione Modulo Media**

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 2.3.0

#### 🎯 **Lettura Essenziale**
1. [readme.md](../topics/readme.md) - Panoramica completa, Upload e Processing.
2. [roadmap.md](../topics/roadmap.md) - Obiettivi di trasformazione e AI 2026.
3. [philosophy.md](../topics/philosophy.md) - "Il file come entità": la nostra visione del media.

#### 🎞️ **Video & Image Processing**
- 🎥 **[FFmpeg Integration](../topics/ffmpeg-integration.md)** - Guida alla gestione video e codec.
- 🖼️ **[Image Optimization](../reference/raccolta-architettura.md#file-management-architecture-250fc52b31)** - Architettura di trasformazione immagini.
- 🔄 **[Auto Conversions](../reference/raccolta-funzionalita.md#conversione-media-7d6aa0b79a)** - Logic per preview e watermark.

#### ☁️ **Cloud & Storage**
- ☁️ **[S3 Integration](file-e-conversioni.md#s3test-corrections-88ef44c403)** - Guida alla configurazione AWS S3/Minio.
- 📁 **[File Management](#file-management-96fcfdf3bd)** - Organizzazione directory e disk strategy.
- 📄 **[Responsive Images](../topics/webm.md)** - Gestione formati moderni (WebP, AVIF).

#### 🎨 **Filament & UI**
- 🖼️ **[Media Library](../../Activity/docs/filament-3.md)** - La libreria media in Filament.
- 🛠️ **[Table Actions](../reference/raccolta-interfaccia.md#filament-table-actions-0caadafd67)** - Azioni di massa su file e directory.

#### 🧪 **Qualità e Sviluppo**
- ✅ **[PHPStan Level 10](../topics/phpstan-level10-fixes.md)** - Report di conformità totale.
- ✅ **[PHPStan Intervention Image v4](storie-concluse.md#0059-intervention-image-phpstan-55bda08f12)** - `class.notFound` su Merge/Strip EXIF.
- 🔬 **[Testing Guidelines](../topics/testing.md)** - Strategie per testare uploa

#### Indice BMAD — Media

_Fonte: `bmad/00-index.md`_

### Indice BMAD — Media

- [Purpose](#purpose-cb867c86a2)
- [Audit](../topics/audit.md)
- [Audit dettagliato](file-e-conversioni.md#media-audit-1fd2895c2f)
- [Architettura](../topics/architecture.md)
- [Decision log](../topics/decision-log.md)
- [Epics](../topics/epics.md)
- [Brainstorming](../topics/brainstorming.md)
- [Piano di miglioramento](prodotto-e-roadmap.md#piano-miglioramento-de30e1ee26)
- [ECC audit](file-e-conversioni.md#media-ecc-audit-cbe9c17030)
- [Story audit modulo](../topics/stories/0031-module-bmad-audit.story.md)
- [ECC](../ecc/00-index.md)
- [Purpose root](../reference/raccolta-conoscenza.md#purpose-cdcef9b403)

#### Media Module - Roadmap

_Fonte: `roadmap/00-index.md`_

### Media Module - Roadmap

> Sistema universale per gestione, trasformazione e ottimizzazione file multimediali.

#### Indice

- [Visione](../topics/vision.md)
- [Fasi di sviluppo](../topics/phases.md)
- [Checklist qualità](../topics/quality.md)
- [Current State](../topics/01-current-state.md)
- [Goals](../topics/02-goals.md)
- [Workstreams](../topics/03-workstreams.md)
- [Milestones](../topics/04-milestones.md)
- [Risks](../reference/raccolta-storie-e-requisiti.md#05-risks-a3c00940d0)
- [Chaos Readiness 2026-03-02](../topics/chaos-readiness-2026-03-02.md)

#### Metriche rapide

| Metrica | Valore |
|---------|--------|
| PHPStan Level 10 | ✅ |
| Test coverage | Target > 85% |

#### Collegamenti

- [00-index modulo](../reference/raccolta-conoscenza.md#00-index-eac342271c)

---

<!-- Merged from 00-index.md, which collided with this file on case-insensitive filesystems. -->

#### 📚 **Indice Documentazione Modulo Media**

_Fonte: `wiki/00-index.md`_

### 📚 **Indice Documentazione Modulo Media**

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 2.3.0

#### 🎯 **Lettura Essenziale**
1. [readme.md](../topics/readme.md) - Panoramica completa, Upload e Processing.
2. [roadmap.md](../topics/roadmap.md) - Obiettivi di trasformazione e AI 2026.
3. [philosophy-3.md](../../../Lang/docs/philosophy-3.md) - "Il file come entità": la nostra visione del media.

#### 🎞️ **Video & Image Processing**
- 🎥 **[FFmpeg Integration](../topics/ffmpeg-integration.md)** - Guida alla gestione video e codec.
- 🖼️ **[Image Optimization](../file-management-architecture-2.md)** - Architettura di trasformazione immagini.
- 🔄 **[Auto Conversions](../reference/raccolta-funzionalita.md#conversione-media-7d6aa0b79a)** - Logic per preview e watermark.

#### ☁️ **Cloud & Storage**
- ☁️ **[S3 Integration](../s3test-corrections-2.md)** - Guida alla configurazione AWS S3/Minio.
- 📁 **[File Management](#file-management-96fcfdf3bd)** - Organizzazione directory e disk strategy.
- 📄 **[Responsive Images](../topics/webm.md)** - Gestione formati moderni (WebP, AVIF).

#### 🎨 **Filament & UI**
- 🖼️ **[Media Library](../../../Activity/docs/filament-3.md)** - La libreria media in Filament.
- 🛠️ **[Table Actions](../reference/raccolta-interfaccia.md#filament-table-actions-0caadafd67)** - Azioni di massa su file e directory.

#### 🧪 **Qualità e Sviluppo**
- ✅ **[PHPStan Level 10](../topics/phpstan-level10-fixes.md)** - Report di conformità totale.
- 🔬 **[Testing Guidelines](../topics/testing.md)** - Strategie per testare upload e stream.
- 🧹 **[PHPMD Analysis](../reference/raccolta-funzionalita.md#cyclomatic-complexity-report-021c74e22e)** - Pulizia degli alg


<a id="api-integration-c8dbbbaef2"></a>

## Topic api-integration

Fonte `wiki/topics/api-integration.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic api-integration"
type: digest
status: active
qmd: "digest ceiling 100 api-integration"
~~~

</details>

Sintesi automatica di 4 documenti (chiave `api-integration`).

#### API Integration

_Fonte: `api-integration.md`_

### API Integration

#### API Integration

_Fonte: `bmad/api-integration.md`_

### API Integration

#### API Integration

_Fonte: `wiki/api-integration.md`_

### API Integration

#### API Integration

_Fonte: `wiki/integrations/api-integration.md`_

### API Integration


<a id="aws-08ee6f3521"></a>

## Topic aws

Fonte `wiki/topics/aws.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic aws"
type: digest
status: active
qmd: "digest ceiling 100 aws"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `aws`).

#### aws

_Fonte: `aws.md`_

https://github.com/kefabean/lambda-transcoder/blob/master/transcoder/transcode.js
---
https://github.com/kefabean/lambda-transcoder/blob/master/transcoder/transcode.js

#### aws

_Fonte: `wiki/_integration/aws.md`_

### aws

<!-- Contenuto migrato da _docs/aws.txt -->

https://github.com/kefabean/lambda-transcoder/blob/master/transcoder/transcode.js

#### aws

_Fonte: `wiki/aws.md`_

https://github.com/kefabean/lambda-transcoder/blob/master/transcoder/transcode.js


<a id="bad-practices-0ad21900ad"></a>

## Topic bad-practices

Fonte `wiki/topics/bad-practices.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic bad-practices"
type: digest
status: active
qmd: "digest ceiling 100 bad-practices"
~~~

</details>

Sintesi automatica di 5 documenti (chiave `bad-practices`).

#### Bad Practices – Media Module

_Fonte: `bad-practices-2.md`_

### Bad Practices – Media Module

- ❌ **VIOLATE** SVG asset location rule (see `svg-asset-location.md`) using invalid paths
- ❌ **USE** `img/svg` instead of proper `resources/svg/` directory
- ❌ **DUPLICATE** SVG files across modules (violates DRY)
- ❌ **IGNORING** size attributes in SVG markup
- ❌ **RELY** on inline SVG without proper sanitization

#### Critical Violation
```php
// ❌ WRONG: SVG in wrong location
<img src="public/images/markers/default.svg">

// ✅ CORRECT: SVG in standard location
@svg('map-marker.svg')
---
```

#### bad-practices

_Fonte: `bad-practices.md`_

```

```
---
title: "bad practices"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "bad practices"
issues: []
discussions: []

#### bad-practices

_Fonte: `bmad/bad-practices.md`_

```

```

#### Bad Practices – Media Module

_Fonte: `wiki/bad-practices-2.md`_

### Bad Practices – Media Module

- ❌ **VIOLATE** SVG asset location rule (see `svg-asset-location.md`) using invalid paths
- ❌ **USE** `img/svg` instead of proper `resources/svg/` directory
- ❌ **DUPLICATE** SVG files across modules (violates DRY)
- ❌ **IGNORING** size attributes in SVG markup
- ❌ **RELY** on inline SVG without proper sanitization

#### Critical Violation
```php
// ❌ WRONG: SVG in wrong location
<img src="public/images/markers/default.svg">

// ✅ CORRECT: SVG in standard location
@svg('map-marker.svg')
```

#### bad-practices

_Fonte: `wiki/bad-practices.md`_

```

```


<a id="file-management-96fcfdf3bd"></a>

## Topic file-management

Fonte `wiki/topics/file-management.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic file-management"
type: digest
status: active
qmd: "digest ceiling 100 file-management"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `file-management`).

#### Media Module - File Management Architecture

_Fonte: `file-management-architecture-2.md`_

### Media Module - File Management Architecture

#### 🎯 Module Overview

Il modulo Media è il sistema centrale per la gestione di file, immagini, video e media assets nell'applicazione. Fornisce upload sicuro, processing automatico, storage distribuito (locale/S3), conversioni on-demand, e gestione avanzata di attachment con metadata completi.

#### 🏗️ Core Architecture

##### Multi-Layer Media System
```
Media Management Stack
├── Upload Layer
│   ├── Temporary Uploads (Session-based)
│   ├── Direct S3 Uploads
│   ├── Chunked Uploads (Large Files)
│   └── Drag & Drop Interface
├── Processing Layer
│   ├── Image Conversions
│   ├── Video Transcoding
│   ├── Thumbnail Generation
│   └── Metadata Extraction
├── Storage Layer
│   ├── Local Filesystem
│   ├── AWS S3
│   ├── CloudFront CDN
│   └── Multi-Region Replication
├── Access Layer
│   ├── Security Policies
│   ├── Signed URLs

## Media Module - File Management Architecture

_Fonte: `file-management-architecture.md`_

# Media Module - File Management Architecture

## 🎯 Module Overview

Il modulo Media è il sistema centrale per la gestione di file, immagini, video e media assets nell'applicazione. Fornisce upload sicuro, processing automatico, storage distribuito (locale/S3), conversioni on-demand, e gestione avanzata di attachment con metadata completi.

## 🏗️ Core Architecture

### Multi-Layer Media System
```
Media Management Stack
├── Upload Layer
│   ├── Temporary Uploads (Session-based)
│   ├── Direct S3 Uploads
│   ├── Chunked Uploads (Large Files)
│   └── Drag & Drop Interface
├── Processing Layer
│   ├── Image Conversions
│   ├── Video Transcoding
│   ├── Thumbnail Generation
│   └── Metadata Extraction
├── Storage Layer
│   ├── Local Filesystem
│   ├── AWS S3
│   ├── CloudFront CDN
│   └── Multi-Region Replication
├── Access Layer
│   ├── Security Policies
│   ├── Signed URLs
│   ├── Access Logging

#### Gestione dei File in <nome progetto>

_Fonte: `file-management.md`_

### Gestione dei File in <nome progetto>

#### Panoramica

Questo documento descrive le best practice per la gestione dei file in <nome progetto>, inclusi il caricamento, l'archiviazione e l'accesso ai file in diverse parti dell'applicazione.

#### Struttura delle Directory

<nome progetto> utilizza una struttura organizzata per l'archiviazione dei file:

```
/storage
  /app
    /public
      /avatars            # Avatar degli utenti
      /certifications     # Certificazioni dei dottori
      /documents          # Documenti generali
      /reports            # Report e documenti generati
      /temp               # File temporanei
```

#### Caricamento dei File

##### Utilizzo di Filament

Per i form amministrativi, <nome progetto> utilizza il componente `FileUpload` di Filament:

```php
use Filament\Forms\Components\FileUpload;
```


<a id="get-temporary-a4d2b71126"></a>

## Topic get-temporary

Fonte `wiki/topics/get-temporary.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic get-temporary"
type: digest
status: active
qmd: "digest ceiling 100 get-temporary"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `get-temporary`).

#### GetTemporaryUploadConversionPathAction

_Fonte: `contracts/get-temporary-upload-conversion-path-action.md`_

### GetTemporaryUploadConversionPathAction

Calcola il percorso `tmp/` delle conversioni di un upload temporaneo. Codice: `app/Actions/TemporaryUpload/GetTemporaryUploadConversionPathAction.php:14-25`.

#### Input

- `Media $media`: servono `uuid` e chiave.

#### Output

- `string`: `tmp/<md5(uuid+id)>/<md5(id+uuid+'conversion')>`, senza slash finale.

#### Invarianti

- **GET-TEMPORARY-UPLOAD-CONVERSION-PATH-INV-1** — Con chiave stringa il risultato è identico a `GenerateTemporaryUploadPathAction::execute($media, 'conversion')`.
  Test: nessuno esplicito.
- **GET-TEMPORARY-UPLOAD-CONVERSION-PATH-INV-2** — Con chiave intera fa fallire `Assert::string`: diverso dal fratello `GenerateTemporaryUploadPathAction`, che usa `Assert::scalar`.
  Test: nessuno.

#### Effetti collaterali

- Nessuno.

#### Errori

- `Webmozart\Assert` per chiave non stringa.

#### Non fa

#### GetTemporaryUploadPathAction

_Fonte: `contracts/get-temporary-upload-path-action.md`_

### GetTemporaryUploadPathAction

Calcola il percorso `tmp/` dell'upload originale di un media. Codice: `app/Actions/TemporaryUpload/GetTemporaryUploadPathAction.php:14-25`.

#### Input

- `Media $media`: servono `uuid`, `id` (chiave) e `uuid`.

#### Output

- `string`: `tmp/<md5(uuid+id)>/<md5(id+uuid+'original')>/`, con slash finale.

#### Invarianti

- **GET-TEMPORARY-UPLOAD-PATH-INV-1** — Per una chiave stringa il risultato è identico a `GenerateTemporaryUploadPathAction::execute($media, 'original')`.
  Test: nessuno esplicito.
- **GET-TEMPORARY-UPLOAD-PATH-INV-2** — Una chiave intera fa fallire `Assert::string` (`InvalidArgumentException`).
  Test: nessuno. Divergenza documentata in `generate-temporary-upload-path-action.md`.

#### Effetti collaterali

- Nessuno.

#### Errori

- `Webmozart\Assert` per chiave non stringa (vedi INV-2).

#### Non fa

#### GetTemporaryUploadResponsivePathAction

_Fonte: `contracts/get-temporary-upload-responsive-path-action.md`_

### GetTemporaryUploadResponsivePathAction

Calcola il percorso `tmp/` delle immagini responsive di un upload temporaneo. Codice: `app/Actions/TemporaryUpload/GetTemporaryUploadResponsivePathAction.php:14-25`.

#### Input

- `Media $media`: servono `uuid` e chiave.

#### Output

- `string`: `tmp/<md5(uuid+id)>/<md5(id+uuid+'responsive')>`, senza slash finale.

#### Invarianti

- **GET-TEMPORARY-UPLOAD-RESPONSIVE-PATH-INV-1** — Con chiave stringa il risultato è identico a `GenerateTemporaryUploadPathAction::execute($media, 'responsive')`.
  Test: nessuno esplicito.
- **GET-TEMPORARY-UPLOAD-RESPONSIVE-PATH-INV-2** — Con chiave intera fa fallire `Assert::string`.
  Test: nessuno.

#### Effetti collaterali

- Nessuno.

#### Errori

- `Webmozart\Assert` per chiave non stringa.

#### Non fa


<a id="index-eb31e6d9e2"></a>

## Topic index

Fonte `wiki/topics/index.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic index"
type: digest
status: active
qmd: "digest ceiling 100 index"
~~~

</details>

Sintesi automatica di 12 documenti (chiave `index`).

#### Media — indice BMAD

_Fonte: `bmad/index.md`_

### Media — indice BMAD

#### Canonico

- [Entry point audit 2026-11-16](#00-index-0bef96c0ba): [purpose](#purpose-cb867c86a2), [architecture](../topics/architecture.md), [decision-log](../topics/decision-log.md), [epics](../topics/epics.md), [brainstorming](../topics/brainstorming.md), [audit](../topics/audit.md), [piano](prodotto-e-roadmap.md#piano-miglioramento-de30e1ee26), [story](../topics/stories/0031-module-bmad-audit.story.md)
- [README BMAD](../topics/readme.md)
- [Architettura](../topics/architecture/)
- [Brainstorming](../topics/brainstorming/)
- [Epiche](../topics/epics/)
- [Stories](../topics/stories/)
- [Wiki del modulo](../wiki/)

#### Legacy da consultare, non da estendere

- [Integration](../_integration/)
- [Archivio wiki](../wiki/_archive/)
- [Superseded wiki](../wiki/superseded/)
- [Raw/import](../raw/)
- [Roadmap](../roadmap/)
- [Chat](../chat/)

La documentazione nuova va in `docs/bmad/`; i duplicati restano referenziati finché una story dedicata non ne decide la migrazione.

#### Html2Pdf - Panoramica e Installazione

_Fonte: `html2pdf/index.md`_

### Html2Pdf - Panoramica e Installazione

Questa sezione fornisce una panoramica generale della libreria Html2Pdf, le novità dell'ultima versione, le istruzioni per l'installazione e l'architettura di integrazione nel progetto.

**Menu di Navigazione:**
*   [Utilizzo Base e Layout](../topics/usage.md)
*   [Guida agli Stili](../topics/styling.md)
*   [Funzionalità Avanzate](../topics/advanced.md)
*   [Integrazione con Laravel e Best Practices](../topics/laravel.md)
*   [Configurazione della Sicurezza](../topics/security.md)

---

#### 📋 Panoramica

**Html2Pdf** è una libreria PHP per convertire HTML in PDF, utilizzata in Laraxot/PTVX per generare documenti PDF da template Blade. Basata su TCPDF, supporta PHP 7.2-8.4.

**Repository:** https://github.com/spipu/html2pdf
**Versione utilizzata:** ^5.2 → **Aggiornato a 5.3.3** (Giugno 2025)
**Licenza:** OSL-3.0

---

#### 🆕 **Novità Versione 5.3.x (2025)**

##### 🔒 **Security Service Avanzato**
Html2Pdf 5.3+ include un [servizio di sicurezza](../topics/security.md) configurabile per proteggere da accessi non autorizzati.

##### 📝 **Supporto Readonly Attributes**
Nuovo supporto per attributi `readonly` negli elementi input e textarea.

#### Media Module Wiki Index

_Fonte: `llm-wiki/index.md`_

### Media Module Wiki Index

> **Module**: Media
> **Purpose**: Module-specific knowledge catalog
> **Created**: 2026-04-15

---

#### Concepts

_No concept pages created yet_

#### Entities

_No entity pages created yet_

#### Sources

_No source summaries created yet_

#### Patterns

_No pattern pages created yet_

#### Decisions

_No architecture decision records yet_

#### Troubleshooting

#### Media Module - Roadmap

_Fonte: `roadmap/index.md`_

### Media Module - Roadmap

> Sistema universale per gestione, trasformazione e ottimizzazione file multimediali.

#### Indice

- [Visione](../topics/vision.md)
- [Fasi di sviluppo](../topics/phases.md)
- [Checklist qualità](../topics/quality.md)
- [Current State](../topics/01-current-state.md)
- [Goals](../topics/02-goals.md)
- [Workstreams](../topics/03-workstreams.md)
- [Milestones](../topics/04-milestones.md)
- [Risks](../reference/raccolta-storie-e-requisiti.md#05-risks-a3c00940d0)

#### Metriche rapide

| Metrica | Valore |
|---------|--------|
| PHPStan Level 10 | ✅ |
| Test coverage | Target > 85% |

#### Collegamenti

- [00-index modulo](../reference/raccolta-conoscenza.md#00-index-eac342271c)

#### Media Module Wiki

_Fonte: `wiki/INDEX.md`_

### Media Module Wiki

#### Indices
- [Rules](../topics/rules/index.md)
- [Skills](../topics/skills/index.md)
- [Commands](../topics/commands/index.md)
- [Memories](../topics/memories/index.md)
- [Concepts](../topics/concepts/index.md)

#### On-Demand Workflow

```bash
qmd search "Media <topic>" --limit 5
```

---
*Updated: 2026-05-11*

#### Composer / nwidart

- [composer-root-minimal-nwidart](../reference/raccolta-conoscenza.md#composer-root-minimal-nwidart-c5951a656e) — root skeleton nwidart (modello laraxot)

#### Media Module - commands Index

_Fonte: `wiki/commands/INDEX.md`_

### Media Module - commands Index

#### Purpose
Index for Media module commands.

#### On-Demand Loading

```bash
qmd search "Media commands" --limit 5
```

#### See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../)

---
*Updated: 2026-05-11*

#### Media Module - concepts Index

_Fonte: `wiki/concepts/INDEX.md`_

### Media Module - concepts Index

#### Purpose
Index for Media module concepts.

#### On-Demand Loading

```bash
qmd search "Media concepts" --limit 5
```

#### See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../)

---
*Updated: 2026-05-11*

#### Media Module Wiki

_Fonte: `wiki/index.md`_

### Media Module Wiki

#### Indices
- [Rules](../topics/rules/index.md)
- [Skills](../topics/skills/index.md)
- [Commands](../topics/commands/index.md)
- [Memories](../topics/memories/index.md)
- [Concepts](../topics/concepts/index.md)

#### On-Demand Workflow

```bash
qmd search "Media <topic>" --limit 5
```

---
*Updated: 2026-05-11*

#### Composer / nwidart

- [composer-root-minimal-nwidart](../reference/raccolta-conoscenza.md#composer-root-minimal-nwidart-c5951a656e) — root skeleton nwidart (modello ptv)

---

<!-- Merged from index.md, which collided with this file on case-insensitive filesystems. -->

---
title: "Media Wiki Index"
module: "Media"

#### Media Module - memories Index

_Fonte: `wiki/memories/INDEX.md`_

### Media Module - memories Index

#### Purpose
Index for Media module memories.

#### On-Demand Loading

```bash
qmd search "Media memories" --limit 5
```

#### See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../)

---
*Updated: 2026-05-11*

#### Media Module - rules Index

_Fonte: `wiki/rules/INDEX.md`_

### Media Module - rules Index

#### Purpose
Index for Media module rules.

#### On-Demand Loading

```bash
qmd search "Media rules" --limit 5
```

#### See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../)

---
*Updated: 2026-05-11*

- [context-overflow-prevention](../../../../../docs/wiki/rules/context-overflow-prevention.md) — prevenzione 262K token overflow; file vietati; tool output compression

#### Indice regole — Modulo Media

_Fonte: `wiki/rules/index.md`_

### Indice regole — Modulo Media

#### Scopo

Raccoglie le regole operative specifiche del modulo `Media`.

#### Ricerca rapida (on-demand)

```bash
qmd search "Media rules" --limit 5
```

#### Regole

- [commit e push dopo modifiche al modulo](../reference/raccolta-conoscenza.md#module-commit-push-after-change-a7b5931953)

---

<!-- Merged from index.md, which collided with this file on case-insensitive filesystems. -->

### Media Module - rules Index

#### Purpose
Index for Media module rules.

#### On-Demand Loading

```bash
qmd search "Media rules" --limit 5
```

#### Media Module - skills Index

_Fonte: `wiki/skills/INDEX.md`_

### Media Module - skills Index

#### Purpose
Index for Media module skills.

#### On-Demand Loading

```bash
qmd search "Media skills" --limit 5
```

#### See Also
- [Root Trigger Map](../../../../../docs/wiki/rules/00-TRIGGER_MAP.md)
- [Root Wiki](../)

---
*Updated: 2026-05-11*

<a id="index-2-093bebe136"></a>

Variante `wiki/topics/index-2.md` di `wiki/topics/index.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic index-2"
type: digest
status: active
qmd: "digest ceiling 100 index-2"
~~~

</details>

> Topic index-2
>
> Sintesi automatica di 7 documenti (chiave `index-2`).
>
> Indice — Media
>
> _Fonte: `index-2.md`_
>
> - [Purpose](#purpose-cb867c86a2)
>
> - [BMAD](../topics/bmad/00-index.md)
>
> - [ECC](../topics/ecc/00-index.md)
>
> - [Audit](../topics/bmad/audit.md)
>
> - [Piano di miglioramento](prodotto-e-roadmap.md#piano-miglioramento-de30e1ee26)
>
> _Fonte: `wiki/commands/index-2.md`_
>
> _Fonte: `wiki/concepts/index-2.md`_
>
> _Fonte: `wiki/index-2.md`_
>
> _Fonte: `wiki/memories/index-2.md`_
>
> _Fonte: `wiki/rules/index-2.md`_
>
> _Fonte: `wiki/skills/index-2.md`_


<a id="ponytail-audit-01faf2e5aa"></a>

## Topic ponytail-audit

Fonte `wiki/topics/ponytail-audit.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic ponytail-audit"
type: digest
status: active
qmd: "digest ceiling 100 ponytail-audit"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `ponytail-audit`).

#### Ponytail audit — Media (over-engineering)

_Fonte: `ponytail-audit-over-engineering.md`_

### Ponytail audit — Media (over-engineering)

**Ultimo run:** 2026-06-30  
**Modulo:** upload, library, media Filament.  
**Hub:** [../../../../docs/audit/ponytail-audit.md](../../../../docs/audit/ponytail-audit.md)  
**Remediation:** [../../../../docs/project/ponytail-audit-remediation.md](../../../../docs/project/ponytail-audit-remediation.md)  
**GitHub monorepo:** [Issue #221](https://github.com/laraxot/base_ptvx_fila5/issues/221) · [Discussion #222](https://github.com/laraxot/base_ptvx_fila5/discussions/222) · [Discussion #228](https://github.com/laraxot/base_ptvx_fila5/discussions/228)

#### Findings

| # | Tag | Cosa | Sostituzione | Path |
|---|-----|------|--------------|------|
| M1 | `delete`→`.bak` | `BaseController` abstract vuoto, zero `extends` nel modulo | `Illuminate\Routing\Controller` o nessun base | `app/Http/Controllers/BaseController.php` |
| M2 | `stdlib` | `intervention/image` (da valutare in hub) | GD/Imagick se copertura sufficiente | `composer.json` |

#### Azione proposta

Rename `.bak` su `BaseController.php` dopo grep globale. Nessun impatto se nessun riferimento.

#### Collegamenti

- [00-index.md](#00-index-0bef96c0ba)
---
- [00-index.md](#00-index-0bef96c0ba)

#### Ponytail-audit 2026-07-02: Media module findings

_Fonte: `ponytail-audit.md`_

### Ponytail-audit 2026-07-02: Media module findings

Source: repo-wide ponytail-audit pattern (same pass as Xot and Notify module findings, see
`Modules/Xot/docs/ponytail-audit-2.md` and `Modules/Notify/docs/ponytail-audit-2.md`).

#### Finding

`Modules/Media/app/Contracts/PathGenerator.php` was an interface with a single near-implementer,
`Modules/Media/app/Support/TemporaryUploadPathGenerator.php`, whose `implements PathGenerator`
line was already commented out (along with the `use` imports for the interface and for
`Spatie\MediaLibrary\Support\PathGenerator\PathGenerator`). A repo-wide grep for `PathGenerator`
across `Modules/` confirmed no other class implements it and nothing binds it in a service
container/provider.

#### Why this is yagni

Per ponytail YAGNI rung: an interface earns its keep only when there are two or more concrete
consumers sharing a boundary. Here there was exactly zero live implementers (the one candidate
implementation had already opted out, in code, via the commented `implements`). The interface
was dead weight: an abstraction with no callers and no swap-need.

#### Fix

Deleted `Modules/Media/app/Contracts/PathGenerator.php`. No replacement introduced.
`TemporaryUploadPathGenerator.php` left as-is (still works standalone, commented-out lines
left in place as a minimal-diff choice).

#### Verification

#### Ponytail audit — Media

_Fonte: `wiki/concepts/ponytail-audit.md`_

### Ponytail audit — Media

**Delta modulo only here.** Ranked list, gate e remediation globale negli hub progetto.

- [Hub audit](../../../../../../docs/qualita/audit/ponytail-audit.md)
- [Remediation](../../../../../../docs/progetto/project/ponytail-audit-remediation.md)
- [Findings Media](../reference/raccolta-verifiche.md#ponytail-audit-over-engineering-3b0962b141)

Aggiornare solo finding e stato specifici di questo modulo.


<a id="purpose-cb867c86a2"></a>

## Topic purpose

Fonte `wiki/topics/purpose.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic purpose"
type: digest
status: active
qmd: "digest ceiling 100 purpose"
~~~

</details>

Sintesi automatica di 3 documenti (chiave `purpose`).

#### Media — perche' esiste

_Fonte: `bmad/purpose.md`_

### Media — perche' esiste

#### Lo scopo in una frase

**Media custodisce i file che fanno da prova a una decisione, e li rende utilizzabili
nei formati che servono senza che il dominio sappia nulla di dischi e conversioni.**

#### L'evidenza

- **49 Action** per soli 124 file PHP: e' il modulo con la densita' operativa piu' alta
  del progetto dopo Xot. Coerente: manipolare file e' fatto di molte operazioni piccole.
- `Media`, `MediaConvert`, `TemporaryUpload`.
- Zero Widget: lavora sotto le altre schermate.

`TemporaryUpload` merita attenzione: un file caricato in un form non ancora salvato
esiste **prima** dell'entita' a cui apparterra'. Gestire quel limbo — e ripulirlo — e'
un problema reale che il modello rende esplicito.

#### Il vincolo che decide tutto: dove finiscono i file

In questo progetto `public_path()` e' **`public_html/`**, fratello di `laravel/`, non
`laravel/public/`. `App\Application::publicPath()` in `bootstrap/app.php` lo garantisce.

Sbagliarlo e' l'errore muto per eccellenza: i file si scrivono, i test passano, e il
**404 arriva solo dal browser in produzione**. Vale per `storage:link`, per il manifest
Vite e per ogni `asset()`. Guardia esistente:
`laravel/tests/Unit/PublicPathPointsToPublicHtmlTest.php`.

#### Come raggiungerlo **meglio**

#### Media — perche' esiste

_Fonte: `purpose.md`_

### Media — perche' esiste

#### Lo scopo in una frase

**Media custodisce i file che fanno da prova a una decisione, e li rende utilizzabili
nei formati che servono senza che il dominio sappia nulla di dischi e conversioni.**

#### L'evidenza

- **49 Action** per soli 124 file PHP: e' il modulo con la densita' operativa piu' alta
  del progetto dopo Xot. Coerente: manipolare file e' fatto di molte operazioni piccole.
- `Media`, `MediaConvert`, `TemporaryUpload`.
- Zero Widget: lavora sotto le altre schermate.

`TemporaryUpload` merita attenzione: un file caricato in un form non ancora salvato
esiste **prima** dell'entita' a cui apparterra'. Gestire quel limbo — e ripulirlo — e'
un problema reale che il modello rende esplicito.

#### Il vincolo che decide tutto: dove finiscono i file

In questo progetto `public_path()` e' **`public_html/`**, fratello di `laravel/`, non
`laravel/public/`. `App\Application::publicPath()` in `bootstrap/app.php` lo garantisce.

Sbagliarlo e' l'errore muto per eccellenza: i file si scrivono, i test passano, e il
**404 arriva solo dal browser in produzione**. Vale per `storage:link`, per il manifest
Vite e per ogni `asset()`. Guardia esistente:
`laravel/tests/Unit/PublicPathPointsToPublicHtmlTest.php`.

#### Come raggiungerlo **meglio**

#### Media — perche' esiste

_Fonte: `wiki/purpose.md`_

### Media — perche' esiste

#### Lo scopo in una frase

**Media custodisce i file che fanno da prova a una decisione, e li rende utilizzabili
nei formati che servono senza che il dominio sappia nulla di dischi e conversioni.**

#### L'evidenza

- **49 Action** per soli 124 file PHP: e' il modulo con la densita' operativa piu' alta
  del progetto dopo Xot. Coerente: manipolare file e' fatto di molte operazioni piccole.
- `Media`, `MediaConvert`, `TemporaryUpload`.
- Zero Widget: lavora sotto le altre schermate.

`TemporaryUpload` merita attenzione: un file caricato in un form non ancora salvato
esiste **prima** dell'entita' a cui apparterra'. Gestire quel limbo — e ripulirlo — e'
un problema reale che il modello rende esplicito.

#### Il vincolo che decide tutto: dove finiscono i file

In questo progetto `public_path()` e' **`public_html/`**, fratello di `laravel/`, non
`laravel/public/`. `App\Application::publicPath()` in `bootstrap/app.php` lo garantisce.

Sbagliarlo e' l'errore muto per eccellenza: i file si scrivono, i test passano, e il
**404 arriva solo dal browser in produzione**. Vale per `storage:link`, per il manifest
Vite e per ogni `asset()`. Guardia esistente:
`laravel/tests/Unit/PublicPathPointsToPublicHtmlTest.php`.

#### Come raggiungerlo **meglio**


<a id="stream-3720e75819"></a>

## Topic stream

Fonte `wiki/topics/stream.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Topic stream"
type: digest
status: active
qmd: "digest ceiling 100 stream"
~~~

</details>

Sintesi automatica di 4 documenti (chiave `stream`).

#### stream

_Fonte: `stream.md`_

https://laravel-news.com/temporary-directory

-----------------------------------------------

use Illuminate\Support\Facades\Http;
use Spatie\TemporaryDirectory\TemporaryDirectory;

// Normalize the video and get the filename
$videoUrl = str($videoUrl)->replace(' ', '%20');
$tmpFile = $videoUrl->afterLast('/');

// Create a temporary directory and download a file to that path
$tmpDir = TemporaryDirectory::make();
$tmpPath = $tmpDir->path($tmpFile);
Http::sink($tmpPath)->throw()->get($videoUrl->toString());

// Process the file

// Cleanup the temporary file
$tmpFile->delete();

----------------------------------------------------------------------------

#### stream

_Fonte: `wiki/_integration/archive/stream.md`_

See canonical documentation: ../../../../../Themes/docs/shared-components/.gitkeep-Modules

#### __stream

_Fonte: `wiki/_integration/stream.md`_

### __stream

<!-- Contenuto migrato da _docs/__stream.txt -->

https://laravel-news.com/temporary-directory

-----------------------------------------------

use Illuminate\Support\Facades\Http;
use Spatie\TemporaryDirectory\TemporaryDirectory;

// Normalize the video and get the filename
$videoUrl = str($videoUrl)->replace(' ', '%20');
$tmpFile = $videoUrl->afterLast('/');

// Create a temporary directory and download a file to that path
$tmpDir = TemporaryDirectory::make();
$tmpPath = $tmpDir->path($tmpFile);
Http::sink($tmpPath)->throw()->get($videoUrl->toString());

// Process the file

// Cleanup the temporary file
$tmpFile->delete();

----------------------------------------------------------------------------

#### stream

_Fonte: `wiki/stream.md`_

https://laravel-news.com/temporary-directory

-----------------------------------------------

use Illuminate\Support\Facades\Http;
use Spatie\TemporaryDirectory\TemporaryDirectory;

// Normalize the video and get the filename
$videoUrl = str($videoUrl)->replace(' ', '%20');
$tmpFile = $videoUrl->afterLast('/');

// Create a temporary directory and download a file to that path
$tmpDir = TemporaryDirectory::make();
$tmpPath = $tmpDir->path($tmpFile);
Http::sink($tmpPath)->throw()->get($videoUrl->toString());

// Process the file

// Cleanup the temporary file
$tmpFile->delete();

----------------------------------------------------------------------------
