---
title: "Media · Strumenti"
type: reference
qmd: "Media Strumenti indice delle fonti consolidate"
tags: [wiki, reference, laraxot]
created: 2026-12-23
updated: 2026-12-24
---

# Media · Strumenti

Le sezioni conservano i testi delle fonti elencate. Le indicazioni storiche vanno confrontate con le decisioni e i contratti correnti.

- [QMD Setup: Module Media](#qmd-setup-b64aa36846) · `QMD-SETUP.md`
- [Disciplina agenti per massimizzare la confidenza](#agent-confidence-discipline-48e1c9807b) · `agent-confidence-discipline.md`
- [Massima confidenza agente](#agent-confidence-protocol-90e3946804) · `agent-confidence-protocol.md`
- [agent edit discipline: puntatore](#agent-edit-discipline-b255247561) · `agent-edit-discipline.md`
- [Configuration](#configuration-ab78ec9b49) · `configuration.md` · stato draft
- [Risoluzione dei Conflitti Git nel Modulo Media](#conflitti-merge-risolti-risoluzione-git-modulo-media-2fb5161263) · `conflitti-merge-risolti-risoluzione-git-modulo-media.md`
- [Audit collisioni Git committate in bashscripts](#git-conflict-resolution-c07f1dea9b) · `git-conflict-resolution.md` · stato draft
- [Handoff — multi-org sync (STORY-003)](#git-multi-org-sync-handoff-caa8b356a5) · `git-multi-org-sync-handoff.md` · stato draft
- [Media {{TYPE^}} LLM Wiki Agent Instructions](#agents-5697e42d78) · `llm-wiki/AGENTS.md`
- [Media {{TYPE^}} LLM Wiki Agent Instructions](#agents-06e19313a1) · `llm-wiki/agents.md`
- [MCP Server Configuration - Media Module](#mcp-configuration-c715fd125d) · `mcp-configuration.md` · stato draft
- [Server MCP consigliati per il modulo Media](#mcp-server-consigliati-modulo-media-63d24eecb0) · `mcp-server-consigliati-modulo-media.md`
- [Server MCP consigliati per il modulo Media](#mcp-server-consigliati-81bcf4e254) · `mcp-server-consigliati.md` · stato draft
- [MCP Server Consigliati per il Modulo Media](#mcp-server-recommended-consigliati-modulo-media-367a4c422a) · `mcp-server-recommended-consigliati-modulo-media.md`
- [MCP Server Consigliati per il Modulo Media](#mcp-server-recommended-f8a928a871) · `mcp-server-recommended.md` · stato draft
- [Server MCP consigliati per il modulo Media](#mcp-server-consigliati-81d280d4f0) · `mcp_server_consigliati.md`
- [MCP Server Consigliati per il Modulo Media](#mcp-server-recommended-1a40b1adf4) · `mcp_server_recommended.md`
- [Perché queste cartelle non devono esistere qui](#no-ai-tool-scaffold-dirs-00691c6c10) · `no-ai-tool-scaffold-dirs.md` · stato draft
- [Git LFS non si usa in questo progetto](#no-git-lfs-d89610fbd1) · `no-git-lfs.md` · stato draft
- [Study](#study-86bfa96103) · `prompts/study.md`
- [QMD Setup per Module **Media**](#qmd-setup-aae4857211) · `qmd-setup.md` · stato draft
- [Media {{TYPE^}} LLM Wiki Agent Instructions](#agents-254792b8f5) · `wiki/AGENTS.md`
- [Disciplina agenti per massimizzare la confidenza](#agent-confidence-discipline-59dabd9b50) · `wiki/agent-confidence-discipline.md` · stato superseded
- [Massima confidenza agente](#agent-confidence-protocol-022cefdbef) · `wiki/agent-confidence-protocol.md`
- [Disciplina edit e qualità (puntatore)](#agent-edit-discipline-2c50971781) · `wiki/agent-edit-discipline.md` · stato draft
- [Agent instructions](#agents-34947056f5) · `wiki/agents.md`
- [Git Conflict Inventory](#git-merge-conflict-inventory-537ef5e8b0) · `wiki/troubleshooting/git-merge-conflict-inventory.md` · stato active

<a id="qmd-setup-b64aa36846"></a>

## QMD Setup: Module Media

Fonte `QMD-SETUP.md`

# QMD Setup per Module **Media**

## Configurazione QMD per Questo Module

### Collection Configuration

Il progetto usa una collection QMD centralizzata in `.qmd/index.yml` che include tutti i moduli.

### Ricerca Locale vs Globale

**Ricerca locale** (solo questo modulo):
\`\`\`bash
qmd search "<topic>" -c media
# Cerca solo in ./laravel/Modules/Media/docs/wiki/
\`\`\`

**Ricerca globale** (tutto il progetto):
\`\`\`bash
qmd search "<topic>"
# Cerca in docs/wiki/ + tutti i moduli
\`\`\`

### Cache Location

- **Cache path**: ${HOME}/.cache/qmd-cache/
- **Fuori dal repo**: ✅ OK: non committata
- **Pulizia cache**: `rm -rf ~/.cache/qmd-cache/`

### Performance Tips

1. **Rebuild index dopo modifiche**:
\`\`\`bash
qmd index rebuild --force
\`\`\`

2. **Usa -c per limitare scope**:
\`\`\`bash
qmd search "form" -c media  # Solo questo modulo
\`\`\`

3. **Evita query troppo generiche**: più specifico = risultati migliori

## Integrazione con l'On-Demand Pattern

## Troubleshooting

| Problema | Soluzione |
|----------|-----------|
| Risultati non aggiornati | `qmd index rebuild --force` |
| Ricerca lenta | Limita con `-c media` |
| Cache corrotta | `rm -rf ~/.cache/qmd-cache/` |

## Riferimenti

- [Global QMD Config](../qmd.md) (root docs)
- [Operational Discipline](../../../../docs/wiki/concepts/llm-wiki-operational-discipline.md)
- [On-Demand Pattern](raccolta-architettura.md#on-demand-pattern-f9bad3ffd7)

---
*Cache: ~/.cache/qmd-cache/ | Index: ~/.cache/qmd-cache/index*


<a id="agent-confidence-discipline-48e1c9807b"></a>

## Disciplina agenti per massimizzare la confidenza

Fonte `agent-confidence-discipline.md`

<details><summary>Metadati della fonte</summary>

~~~yaml
qmd: "agent confidence discipline"
issues: []
discussions: []
title: "Disciplina agenti per massimizzare la confidenza"
type: rule
status: approved
tags: [agent, confidence, verification]
created: "2026-05-26"
updated: "2026-05-26"
related:
  - "../../Xot/docs/wiki/concepts/agent-confidence-discipline.md"
issue: "https://github.com/provtv/base_ptv_fila5_mono/issues/152"
~~~

</details>

# Disciplina agenti per massimizzare la confidenza

Regola canonica: [../../Xot/docs/wiki/concepts/agent-confidence-discipline.md](../../Xot/docs/wiki/concepts/agent-confidence-discipline.md).

Sintesi: verificare prima di affermare; riprodurre prima di correggere; documentare prove, dubbi e rischio residuo; rispondere in italiano sintetico.


<a id="agent-confidence-protocol-90e3946804"></a>

## Massima confidenza agente

Fonte `agent-confidence-protocol.md` · stato approved

# Massima confidenza agente

Stub DRY. Regola canonica: [../../../../docs/wiki/rules/agent-confidence-protocol.md](../../../../docs/wiki/rules/agent-confidence-protocol.md).

Checklist locale: issue GitHub, wiki owner, file letti a chunk, gate eseguiti, log aggiornato, limiti dichiarati.


<a id="agent-edit-discipline-b255247561"></a>

## agent edit discipline: puntatore

Fonte `agent-edit-discipline.md`

# Disciplina edit e qualità (puntatore)

Stub **DRY**: policy nella wiki di progetto; discussioni GitHub issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124) e [#138](https://github.com/provtv/base_ptv_fila5_mono/issues/138).

## Link operativi

- Regola canonica: [../../../../docs/wiki/rules/validation-post-edit-rule.md](../../../../docs/wiki/rules/validation-post-edit-rule.md)
- How-to issue ↔ wiki: [../../../../docs/wiki/how-to/github-issue-agent-discipline.md](../../../../docs/wiki/how-to/github-issue-agent-discipline.md)
- Context overflow / Autocompact: [../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md](../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md)
- Deduplica docs: [../../../../docs/wiki/how-to/module-docs-deduplication.md](../../../../docs/wiki/how-to/module-docs-deduplication.md)
- Prompt LLM: [../../../../bashscripts/tools/prompts/llm-wiki.txt](../../../../../../bashscripts/tools/prompts/llm-wiki.txt) §2.1
- Autocompact thrashing (recovery): [../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md](../../../../docs/wiki/how-to/autocompact-thrashing-recovery.md)


<a id="configuration-ab78ec9b49"></a>

## Configuration

Fonte `configuration.md` · stato draft


<a id="conflitti-merge-risolti-risoluzione-git-modulo-media-2fb5161263"></a>

## Risoluzione dei Conflitti Git nel Modulo Media

Fonte `conflitti-merge-risolti-risoluzione-git-modulo-media.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Risoluzione dei Conflitti Git nel Modulo Media"
module: "Media"
type: concept
tags: [conflitti, merge, risolti, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "conflitti merge risolti 1"
related:
  - "./webm.md"
status: superseded
superseded_by: conflitti-merge-risolti.md
~~~

</details>

Testo uguale o quasi a [Risoluzione dei Conflitti Git nel Modulo Media](raccolta-funzionalita.md#conflitti-merge-risolti-5ceb89afd9). Originale: `git show f6c6bfbc93:laravel/Modules/Media/docs/wiki/reference/raccolta-strumenti.md`.

Righe presenti solo qui:


**Risoluzione dei Conflitti Git nel Modulo Media**


<a id="git-conflict-resolution-c07f1dea9b"></a>

## Audit collisioni Git committate in bashscripts

Fonte `git-conflict-resolution.md` · stato draft

Risoluzione deterministica per singolo blocco: lato non vuoto, superset, metadata `updated` più recente, quindi HEAD come spareggio conservativo.

| File | Blocchi | Decisioni | SHA-256 prima → dopo |
|---|---:|---|---|
| `laravel/Modules/Media/docs/code-quality-improvement-report.md` | 1 | shorter_tiebreak=1 | `dd69871c8241` → `1753fade1da4` |


<a id="git-multi-org-sync-handoff-caa8b356a5"></a>

## Handoff — multi-org sync (STORY-003)

Fonte `git-multi-org-sync-handoff.md` · stato draft

#### Scopo

Allineare questo owner ai remote raggiungibili (**0 0**, working tree clean) e documentare decisioni di sessione 2026-07-21.

#### Perché

Un tree dirty o un remote dietro/avanti **non** è sincronizzato, anche se l’altro org è a posto. Su PTVX i path vivono in `gitmodules.ini` con org `provtv` (+ `laraxot` se esiste).

#### Link

| Tipo | URL |
|------|-----|
| Issue owner | https://github.com/provtv/module_media_fila5/issues/13 |
| Discussion | https://github.com/provtv/base_ptv_fila5/discussions/204 |
| Hub base issue | https://github.com/provtv/base_ptv_fila5/issues/203 |
| Hub base discussion | https://github.com/provtv/base_ptv_fila5/discussions/204 |
| Story monorepo | `docs/stories/STORY-003-multi-org-sync-geo-boundary-bashscripts.md` |

#### Regole rapide

1. `cd` owner → `git remote -v` → fetch tutti → merge senza force → push tutti
2. Dopo edit PHP: phpstan/phpmd/phpinsights scoped (prompt `02-gitmodules-sync.md`)
3. Mai `git restore` — forward-only
4. UI: non reintrodurre `InteractiveMap` (dominio Geo)

#### Note owner

Sync multi-org verificato (dirty tree + env S3/Intervention v4 nella sessione).

#### Stato sync 2026-07-23

- Remotes: `laraxot` + `provtv` (entrambi `git@github.com:.../module_media_fila5.git`), entrambi **reachable**.
- Working tree già pulito al check (nessun commit locale da fare in questo giro).
- `laraxot/dev`: **0 avanti / 0 dietro** — già allineato.
- `provtv/dev`: eravamo **3 commit avanti** (`688021b` merge da laraxot, `d0a6177`, `d7f0ecc` release 0.0.3-dev.10), merge-base presente (storia correlata, non unrelated) → `git push provtv dev` fast-forward `ee8c47f..688021b`, nessun conflitto.
- Nessun merge/rebase necessario, nessuna risoluzione di conflitti.
- Nota: una sessione precedente (2026-07-22 ~23:05, vedi `docs/chat/multi-agent-standing-coordination.md`) aveva segnalato Media come `DIVERGE`; al check odierno la situazione risultava già risolta/allineata (probabile fix di un'altra sessione nel frattempo).
- Finale `git status`: `On branch dev`, up to date con `provtv/dev` e `laraxot/dev`, working tree clean.

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
# Handoff: multi-org sync (STORY-003)
~~~~~~

</details>


<a id="agents-5697e42d78"></a>

## Media {{TYPE^}} LLM Wiki Agent Instructions

Fonte `llm-wiki/AGENTS.md`

Testo uguale o quasi a [Media {{TYPE^}} LLM Wiki Agent Instructions](../argomenti/documentazione-e-agenti.md#agents-2-71e0d55e26). Originale: `git show f6c6bfbc93:laravel/Modules/Media/docs/wiki/reference/raccolta-strumenti.md`.

Righe presenti solo qui:


**Related Documentation**

<!-- Merged from agents.md, which collided with this file on case-insensitive filesystems. -->


<a id="agents-06e19313a1"></a>

## Media {{TYPE^}} LLM Wiki Agent Instructions

Fonte `llm-wiki/agents.md`

Testo uguale o quasi a [Media {{TYPE^}} LLM Wiki Agent Instructions](../argomenti/documentazione-e-agenti.md#agents-2-71e0d55e26), [Media {{TYPE^}} LLM Wiki Agent Instructions](#agents-5697e42d78). Originale: `git show f6c6bfbc93:laravel/Modules/Media/docs/wiki/reference/raccolta-strumenti.md`.


<a id="mcp-configuration-c715fd125d"></a>

## MCP Server Configuration - Media Module

Fonte `mcp-configuration.md` · stato draft

**Status**: ✅ Configured
**MCP Servers**: Asana, ClickUp, Filesystem, Database, Redmine (Planned)

---

#### 📋 Overview

The Media module's MCP configuration enables AI assistants to interact with:
- **Asana Work Graph** - Task and project management
- **ClickUp Workspace** - Advanced task workflows and time tracking
- **Redmine** - Project management (planned, requires self-hosted instance)
- **Filesystem** - Direct file access
- **Database** - SQLite queries for data inspection

---

#### 🔧 Configuration

##### Active MCP Servers

```json
{
  "mcpServers": {
    "asana": {
      "command": "npx",
      "args": ["mcp-remote", "https://mcp.asana.com/sse"],
      "description": "Asana Work Graph integration"
    },
    "clickup": {
      "command": "npx",
      "args": ["-y", "mcp-remote", "https://mcp.clickup.com/mcp"],
      "description": "ClickUp workspace integration"
    },
    "filesystem": {
      "command": "npx",
      "args": ["-y", "@modelcontextprotocol/server-filesystem", "/var/www/_bases/base_<nome progetto>/laravel"],
      "description": "Access to Media module files"
    },
    "database": {
      "command": "npx",
      "args": ["-y", "@bytebase/dbhub"],
      "env": {
        "DATABASE_URL": "sqlite:///var/www/_bases/base_<nome progetto>/laravel/database/database.sqlite"
      },
      "description": "SQLite database queries"
    }
  }
}
```

---

#### 🚀 Usage Examples

##### Asana Integration
```bash
# Create task
"Create task in '<nome progetto> - Media Module' project: 'Increase test coverage to 90%'"

# Update status
"Update task 'Reduce PHPStan suppressions' status to 'In Progress'"

# Log time
"Log 3 hours on task 'Consolidate documentation'"
```

##### ClickUp Integration
```bash
# Create task
"Create task in 'Media Development' space: 'Increase test coverage to 90%'"

# Update status
"Update task 'Reduce PHPStan suppressions' status to 'In Progress'"

# Log time
"Log 3 hours on task 'Consolidate documentation'"
```

##### Redmine Integration (Planned)
```bash
# Create issue
"Create issue in project 'Media Module': task 'Increase test coverage to 90%' (Priority: Medium)"
```

---

#### 📊 MCP Servers Comparison

| Server | Status | Auth | Best For |
|--------|--------|------|----------|
| **Asana** | ✅ Active | OAuth | Established workflows |
| **ClickUp** | ✅ Active | OAuth | Time tracking, reports |
| **Redmine** | 🔄 Planned | API Key | Self-hosted, custom workflows |
| **Filesystem** | ✅ Active | N/A | Direct file access |
| **Database** | ✅ Active | N/A | Schema inspection |

---

#### 📝 Best Practices

1. **Task Naming Convention**: Include module prefix `[Media]`
2. **Tagging**: Use consistent tags across platforms
3. **Use Asana for**: Established workflows, team collaboration
4. **Use ClickUp for**: Time tracking, executive reports
5. **Use Redmine for**: Self-hosted requirements (when implemented)

---

#### 📚 Related Documentation

- [Asana MCP Configuration](../../../../../../docs/mcp-asana-configuration.md)
- [ClickUp MCP Configuration](../../../../../../docs/mcp-clickup-configuration.md)
- [Redmine MCP Configuration](../../../../../../docs/mcp-redmine-configuration.md)
- [Media Module Roadmap](../../roadmap-%5Bdate%5D.md)

---

#### 🔄 Updates

- **[DATE]**: Added ClickUp support
- **[DATE]**: Planned Redmine integration
- **Servers Active**: 4 (Asana, ClickUp, Filesystem, Database)

---

**Module**: Media (File & Asset Management)
**MCP Version**: 2.0.0
---
**Last Review**: 31 Gennaio 2026


<a id="mcp-server-consigliati-modulo-media-63d24eecb0"></a>

## Server MCP consigliati per il modulo Media

Fonte `mcp-server-consigliati-modulo-media.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Server MCP consigliati per il modulo Media"
module: "Media"
type: concept
tags: [mcp, server, consigliati, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "mcp server consigliati 1"
related:
  - "./webm.md"
status: superseded
superseded_by: mcp-server-consigliati.md
~~~

</details>

Testo uguale o quasi a [Server MCP consigliati per il modulo Media](#mcp-server-consigliati-81bcf4e254). Originale: `git show f6c6bfbc93:laravel/Modules/Media/docs/wiki/reference/raccolta-strumenti.md`.

Righe presenti solo qui:


**Server MCP consigliati per il modulo Media**


<a id="mcp-server-consigliati-81bcf4e254"></a>

## Server MCP consigliati per il modulo Media

Fonte `mcp-server-consigliati.md` · stato draft

#### Scopo del modulo
Gestione, manipolazione e automazione di file e media.

#### Server MCP consigliati
- **filesystem**: Per leggere/scrivere file, gestire asset e media.
- **fetch**: Per recuperare dati o file da fonti esterne.
- **memory**: Per mantenere stato tra operazioni di manipolazione file/media.
- **everything**: Per avere tutte le funzionalità MCP disponibili.

#### Esempio di configurazione MCP
```json
{
  "mcpServers": {
    "filesystem": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-filesystem"] },
    "fetch": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-fetch"] },
    "memory": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-memory"] },
    "everything": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-everything"] }
  }
}
```

**Nota:**
Aggiungi solo i server che realmente ti servono per il tuo workflow.


<a id="mcp-server-recommended-consigliati-modulo-media-367a4c422a"></a>

## MCP Server Consigliati per il Modulo Media

Fonte `mcp-server-recommended-consigliati-modulo-media.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "MCP Server Consigliati per il Modulo Media"
module: "Media"
type: concept
tags: [mcp, server, recommended, 1]
created: 2026-07-14
updated: 2026-07-14
qmd: "mcp server recommended 1"
related:
  - "./webm.md"
status: superseded
superseded_by: mcp-server-recommended.md
~~~

</details>

Testo uguale o quasi a [MCP Server Consigliati per il Modulo Media](#mcp-server-recommended-f8a928a871). Originale: `git show f6c6bfbc93:laravel/Modules/Media/docs/wiki/reference/raccolta-strumenti.md`.

Righe presenti solo qui:


**MCP Server Consigliati per il Modulo Media**


<a id="mcp-server-recommended-f8a928a871"></a>

## MCP Server Consigliati per il Modulo Media

Fonte `mcp-server-recommended.md` · stato draft

#### Scopo del Modulo
Gestione media, upload, conversioni e streaming.

#### Server MCP Consigliati
- `filesystem`: Per gestione file media, upload e conversioni.
- `fetch`: Per recupero o invio media a servizi esterni.
- `memory`: Per caching temporaneo durante le operazioni di conversione.

#### Configurazione Minima Esempio
```json
{
  "mcpServers": {
    "filesystem": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-filesystem"] },
    "fetch": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-fetch"] },
    "memory": { "command": "npx", "args": ["-y", "@modelcontextprotocol/server-memory"] }
  }
}
```

#### Note
- Personalizza la configurazione per esigenze di streaming o CDN.


<a id="mcp-server-consigliati-81d280d4f0"></a>

## Server MCP consigliati per il modulo Media

Fonte `mcp_server_consigliati.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Server MCP consigliati per il modulo Media"
module: "Media"
type: concept
tags: [mcp, server, consigliati]
created: 2026-07-14
updated: 2026-07-14
qmd: "mcp server consigliati"
related:
  - "./webm.md"
status: superseded
superseded_by: mcp-server-consigliati.md
~~~

</details>

Testo uguale o quasi a [Server MCP consigliati per il modulo Media](#mcp-server-consigliati-81bcf4e254). Originale: `git show f6c6bfbc93:laravel/Modules/Media/docs/wiki/reference/raccolta-strumenti.md`.


<a id="mcp-server-recommended-1a40b1adf4"></a>

## MCP Server Consigliati per il Modulo Media

Fonte `mcp_server_recommended.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "MCP Server Consigliati per il Modulo Media"
module: "Media"
type: concept
tags: [mcp, server, recommended]
created: 2026-07-14
updated: 2026-07-14
qmd: "mcp server recommended"
related:
  - "./webm.md"
status: superseded
superseded_by: mcp-server-recommended.md
~~~

</details>

Testo uguale o quasi a [MCP Server Consigliati per il Modulo Media](#mcp-server-recommended-f8a928a871). Originale: `git show f6c6bfbc93:laravel/Modules/Media/docs/wiki/reference/raccolta-strumenti.md`.


<a id="no-ai-tool-scaffold-dirs-00691c6c10"></a>

## Perché queste cartelle non devono esistere qui

Fonte `no-ai-tool-scaffold-dirs.md` · stato draft

Regola canonica: [module-theme-root-cleanup.md — Rule 5](../../../../../../docs/wiki/rules/module-theme-root-cleanup.md).

Rimosse in questo modulo: `_docs/`, `scripts/`, `bashscripts/`, `docs/archive|archived|legacy|workbench/`, `.circleci/`, `.claude-audit/`, `tests/.claude-audit/`, `_bmad-output/`, `test-results/`, `.devcontainer/`, `.kilocode/`, `.kiro/`, `.ralph/` (dove presenti) e aggiunte al `.gitignore` di questo modulo.

**Perché**: questo modulo vive anche come repo Git indipendente (multi-repo); ogni agente/tool AI o pipeline CI che gira in quella root scrive lì la propria cache/scaffold locale (skill `.kiro/`, output `_bmad-output/`, stato `.ralph/`, audit `.claude-audit/`, log `test-results/`), ignorando che quella root è in realtà un sotto-albero del monorepo con le proprie convenzioni: `docs/` unica per la conoscenza riusabile, `bashscripts/` unica alla root del monorepo, `build/` unico per gli artefatti generati. Un secondo posto per la stessa categoria di contenuto è entropia, non struttura — se il tool lo rigenera, il `.gitignore` aggiornato lo tiene fuori dal tracking invece di doverlo ripulire ogni sessione.

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
# Perché queste cartelle non devono esistere qui
~~~~~~

</details>


<a id="no-git-lfs-d89610fbd1"></a>

## Git LFS non si usa in questo progetto

Fonte `no-git-lfs.md` · stato draft

Vale anche per il modulo Media: i binari (immagini, font, PDF, archivi) sono blob git
normali, il `.gitattributes` del modulo e' la copia del prototipo e non si modifica a mano.

Regola completa, perche', prototipo, verifica e bonifica:
[docs/agenti-e-operazioni/rules/no-git-lfs-rule.md](../../../../../../docs/agenti-e-operazioni/rules/no-git-lfs-rule.md).

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
# Git LFS non si usa in questo progetto
Vale per il repo root, per `bashscripts/` e per ogni modulo e tema. Questo modulo non fa
eccezione.
I binari: immagini, font, PDF, archivi: si versionano come **blob git normali**.
Vietato:
- aggiungere `filter=lfs diff=lfs merge=lfs` in un qualunque `.gitattributes`;
- eseguire `git lfs install` o `git lfs track` dentro questo repo;
- committare come contenuto di un file il testo `version https://git-lfs.github.com/spec/v1`.
## Perche'
Non e' una preferenza di stile, e' il risultato di incidenti ripetuti.
- **Gli asset sono piccoli.** Circa 10 MB in tutto il progetto: LFS non porta nessun
  beneficio e aggiunge un punto di rottura.
- **I puntatori orfani.** LFS ha prodotto piu' volte file il cui contenuto committato era
  il testo del puntatore invece del binario. Il push viene respinto con
  `GH008: unknown Git LFS objects`, e a runtime immagini e SVG sono rotti.
- **Il workflow multi-org lo rende irrecuperabile.** Questo progetto pubblica su due
  organizzazioni (`laraxot` e `provtv`). Gli oggetti LFS non erano presenti su entrambe:
  un puntatore che punta a un oggetto che nessun remote ha e' un file perduto.
## Il prototipo
Fonte unica: `bashscripts/templates/gitattributes.module`. Il `.gitattributes` di questo
modulo ne e' una copia identica e **non va modificato a mano**: si modifica il prototipo e
si rilancia il sync, altrimenti alla propagazione successiva la modifica sparisce.
bash bashscripts/templates/sync-gitattributes-modules.sh
```gitattributes
# Prototipo .gitattributes per laravel/Modules/* e laravel/Themes/*
# Canon: bashscripts/ai/wiki/rules/no-git-lfs.md
# Sync:  bash bashscripts/templates/sync-gitattributes-modules.sh
# Git LFS VIETATO. I binari sono blob git normali.
# Mai: filter=lfs / diff=lfs / merge=lfs
* text=auto
*.css linguist-vendored
*.scss linguist-vendored
*.js linguist-vendored
CHANGELOG.md export-ignore
# Binari come blob git normali: NIENTE git-lfs.
# `binary` disattiva diff e normalizzazione di fine riga.
# `!filter` annulla un eventuale filter.lfs ereditato dalla configurazione di sistema:
# e' questa la protezione vera, perche' filter.lfs.* puo' restare installato sulla
# macchina per altri progetti e senza `!filter` verrebbe applicato anche qui.
*.png binary !filter
*.jpg binary !filter
*.jpeg binary !filter
*.gif binary !filter
*.webp binary !filter
*.ico binary !filter
*.svg binary !filter
*.pdf binary !filter
*.zip binary !filter
*.woff binary !filter
*.woff2 binary !filter
*.ttf binary !filter
*.eot binary !filter
*.otf binary !filter
*.mp4 binary !filter
*.psd binary !filter
*.phar binary !filter
*.db binary !filter
*.sqlite binary !filter
### Perche' `binary !filter` e non solo `binary`
`binary` disattiva diff e normalizzazione di fine riga, ma **non** impedisce a un filtro
LFS di intervenire. `!filter` annulla per path qualunque `filter.lfs` ereditato.
Serve davvero: su questa macchina `filter.lfs.*` e' installato a livello **system**
(`git config --system`) e serve ad altri progetti: `base_predict_fila5` ha 38 file
legittimamente in LFS. Non si disinstalla il pacchetto. Cio' che tiene questo monorepo
fuori da LFS non e' l'assenza del filtro, e' il `!filter` del prototipo.
### Una sola `.gitattributes` per modulo
Solo la root del modulo puo' averne una. Una `.gitattributes` in una sottocartella
sovrascrive la policy per i path che copre, ed e' il modo in cui LFS e' rientrato dalla
finestra le altre volte. Lo script di sync le cancella.
bash bashscripts/tools/check-no-git-lfs.sh
Esce 0 se pulito, 1 con l'elenco. Controlla sei cose: righe `filter=lfs` attive nei
`.gitattributes` (le righe di commento del prototipo citano la stringa e sono escluse),
marker di conflitto negli stessi file, puntatori nei file committati, file tracciati da
LFS, hook LFS in `.git/hooks/`, e testo di puntatore annegato dentro artefatti di build.
Due trappole che quel controllo evita e che a mano si sbagliano:
1. **`grep filter=lfs` da 12 risultati anche quando tutto e' pulito**, perche' il
   prototipo cita la stringa nella propria intestazione. Va cercata la riga *attiva*:
   `grep "^[^#]*filter=lfs"`.
2. **Invocare `git lfs` ricrea cio' che si sta verificando.** Un `git lfs ls-files` di
   controllo riscrive `lfs.repositoryformatversion` nel config locale. Se la sezione
   `[lfs]` ricompare dopo un check, l'ha creata il check.
## Se LFS e' rientrato
Ripulire i `.gitattributes` non basta: `git lfs install` lascia hook e configurazione
dentro `.git/`, che nessuna ricerca sui file versionati trova. Il monorepo ha un repo per
la root, uno per `laravel/`, uno per `bashscripts/` e uno per ogni modulo e tema: la
bonifica va ripetuta su ognuno.
for d in . laravel bashscripts laravel/Modules/*/ laravel/Themes/*/; do
  [ -e "$d/.git" ] || continue
  (cd "$d" && git lfs uninstall --local)
  (cd "$d" && git config --local --remove-section lfs 2>/dev/null)
`--local` e' la parola chiave: agisce sul singolo repository e non tocca l'installazione
di sistema.
## Se un file e' diventato un puntatore
In un conflitto fra un lato puntatore e un lato con contenuto reale, si tiene **sempre il
contenuto reale**. Se entrambi i lati sono puntatori, si recupera dalla cache locale:
oid=$(sed -n 's|^oid sha256:||p' path/al/file.svg | head -1)
cp ".git/lfs/objects/${oid:0:2}/${oid:2:2}/$oid" path/al/file.svg
Il caso peggiore non e' il puntatore ma il **blob ibrido**: le tre righe del puntatore e,
subito sotto, il payload reale, nato da un merge risolto concatenando invece di scegliere.
`git lfs ls-files` non lo elenca perche' non e' un puntatore valido, il file si apre e
sembra pieno, ma nessun parser lo accetta. Si riconosce dalla dimensione: pesa esattamente
il payload piu' l'intestazione.
## Non tutto cio' che sembra rotto viene da LFS
Verificato su questo progetto il 1 settembre 2026: **1355 fra immagini e PDF esaminati per
magic number, zero puntatori**. Le 43 immagini con header non valido avevano due cause
diverse, nessuna delle due LFS:
- **39** erano placeholder da 3 byte con dentro la stringa `png`, artefatti di un test
  finiti committati;
- **4** erano stub markdown a cui era rimasta l'estensione `.png` / `.jpg`, prodotti da una
  de-duplicazione che aveva sostituito il binario con un rimando a un percorso canonico
  mai esistito. Recuperate dalla storia del modulo.
Prima di dare la colpa a LFS conviene guardare i primi byte del file: un puntatore comincia
con `version https://git-lfs.github.com/spec/v1`, e qualunque altra cosa e' un altro
## Canone
`bashscripts/ai/wiki/rules/no-git-lfs.md`: regola completa, storico degli incidenti e
procedura per gli oggetti mancanti in push.
~~~~~~

</details>


<a id="study-86bfa96103"></a>

## Study

Fonte `prompts/study.md`

studia molto a fondo https://github.com/protonemedia/laravel-ffmpeg  e aggiorna le tue cartelle docs, le tue rules, le tue memories e le tue skills

→ studio consolidato in:
- `ffmpeg-integration.md` (overview integrazione)
- `ffmpeg-usage.md` (pattern canonici di utilizzo)


<a id="qmd-setup-aae4857211"></a>

## QMD Setup per Module **Media**

Fonte `qmd-setup.md` · stato draft

Testo uguale o quasi a [QMD Setup: Module Media](#qmd-setup-b64aa36846). Originale: `git cat-file -p 8bbe0a3118aa8affb497b6acc7b8e28d50edf1e8`.


<a id="agents-254792b8f5"></a>

## Media {{TYPE^}} LLM Wiki Agent Instructions

Fonte `wiki/AGENTS.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "Media {{TYPE^}} LLM Wiki Agent Instructions"
module: "Media"
type: concept
tags: [AGENTS]
created: 2026-07-14
updated: 2026-07-14
qmd: "agents"
related:
  - "./webm.md"
status: superseded
superseded_by: ../llm-wiki/AGENTS.md
~~~

</details>

Testo uguale o quasi a [Media {{TYPE^}} LLM Wiki Agent Instructions](../argomenti/documentazione-e-agenti.md#agents-2-71e0d55e26), [Media {{TYPE^}} LLM Wiki Agent Instructions](#agents-5697e42d78). Originale: `git show f6c6bfbc93:laravel/Modules/Media/docs/wiki/reference/raccolta-strumenti.md`.


<a id="agent-confidence-discipline-59dabd9b50"></a>

## Disciplina agenti per massimizzare la confidenza

Fonte `wiki/agent-confidence-discipline.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Disciplina agenti per massimizzare la confidenza"
type: alias
status: superseded
canonical: "bmad/agent-confidence-discipline.md"
qmd: "agent-confidence-discipline alias superseded"
~~~

</details>

# Disciplina agenti per massimizzare la confidenza

Documento identico al canonico: [agent-confidence-discipline.md](raccolta-storie-e-requisiti.md#agent-confidence-discipline-376e6c84d5).

Canonico: `laravel/Modules/Media/docs/bmad/agent-confidence-discipline.md`. Qui non ci sono istruzioni: seguire il file collegato.


<a id="agent-confidence-protocol-022cefdbef"></a>

## Massima confidenza agente

Fonte `wiki/agent-confidence-protocol.md` · stato approved

# Massima confidenza agente

Stub DRY. Regola canonica: [../../../../docs/wiki/rules/agent-confidence-protocol.md](../../../../../docs/wiki/rules/agent-confidence-protocol.md).

Checklist locale: issue GitHub, wiki owner, file letti a chunk, gate eseguiti, log aggiornato, limiti dichiarati.


<a id="agent-edit-discipline-2c50971781"></a>

## Disciplina edit e qualità (puntatore)

Fonte `wiki/agent-edit-discipline.md` · stato draft

Stub **DRY**: policy nella wiki di progetto; discussioni GitHub issue [#124](https://github.com/provtv/base_ptv_fila5_mono/issues/124) e [#138](https://github.com/provtv/base_ptv_fila5_mono/issues/138).

#### Link operativi

- Regola canonica: [../../../../docs/wiki/rules/validation-post-edit-rule.md](../../../../../docs/wiki/rules/validation-post-edit-rule.md)
- How-to issue ↔ wiki: [../../../../../bashscripts/ai/wiki/how-to/git-github.md#github-issue-agent-discipline](../../../../../../bashscripts/ai/wiki/how-to/git-github.md#github-issue-agent-discipline)
- Context overflow / Autocompact: [../../../../../bashscripts/ai/wiki/how-to/agents-context-tooling.md#autocompact-thrashing-recovery](../../../../../../bashscripts/ai/wiki/how-to/agents-context-tooling.md#autocompact-thrashing-recovery)
- Deduplica docs: [../../../../../bashscripts/ai/wiki/how-to/modules-ops.md#module-docs-deduplication](../../../../../../bashscripts/ai/wiki/how-to/modules-ops.md#module-docs-deduplication)
- Prompt LLM: [../../../../bashscripts/tools/prompts/llm-wiki.txt](../../../../../bashscripts/tools/prompts/llm-wiki.txt) §2.1
- Autocompact thrashing (recovery): [../../../../../bashscripts/ai/wiki/how-to/agents-context-tooling.md#autocompact-thrashing-recovery](../../../../../../bashscripts/ai/wiki/how-to/agents-context-tooling.md#autocompact-thrashing-recovery)


<a id="agents-34947056f5"></a>

## Agent instructions

Fonte `wiki/agents.md`

Testo uguale o quasi a [Media {{TYPE^}} LLM Wiki Agent Instructions](../argomenti/documentazione-e-agenti.md#agents-2-71e0d55e26), [Media {{TYPE^}} LLM Wiki Agent Instructions](#agents-5697e42d78). Originale: `git show f6c6bfbc93:laravel/Modules/Media/docs/wiki/reference/raccolta-strumenti.md`.


<a id="git-merge-conflict-inventory-537ef5e8b0"></a>

## Git Conflict Inventory

Fonte `wiki/troubleshooting/git-merge-conflict-inventory.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
status: active
issues: []
discussions: []
title: "Git Conflict Inventory"
module: "Media"
type: concept
tags: [git, merge, conflict, inventory]
created: 2026-07-14
updated: 2026-12-16
qmd: "git merge conflict inventory"
related:
  - "./webm.md"
~~~

</details>

- Date: 2026-12-16
- Owner: Modules/Media
- Files with conflict markers: 0 (`rg -l '^<<<<<<<' laravel/Modules/Media`)

#### Files

_(nessuno)_

#### Notes

- Inventory generated from `rg -l '^<<<<<<<'`.
- Pass 2026-12-16: docs ADR/story path e Action `Get*` (non `Resolve*`) preferiti da HEAD; `superseded/config.php` resta `return []`.
- Use this list as a volatile coordination map; re-open each file before editing because other agents may resolve items in parallel.

<details><summary>Righe della copia precedente che non stanno altrove</summary>

~~~~~~text
- Date: 2026-04-28
- Files with conflict markers: 1
- docs/wiki/README.md
~~~~~~

</details>
