---
title: "Overflow history (ceiling 100)"
type: digest
status: active
qmd: "digest ceiling 100 overflow-history"
---

# Overflow history (ceiling 100)

Overflow force-cap: 14 file oltre target 100.

### `architecture-rules.md` — Architecture rules (puntatore)


# Architecture rules (puntatore)

Regole globali: [../../../../docs/wiki/rules/00-TRIGGER_MAP.md](../../../../docs/wiki/rules/00-TRIGGER_MAP.md).

### `bmad/architecture.md` — Architettura — Media


# Architettura — Media

Verificata sul codice il 2026-11-16 (127 PHP in `app/`, 51 Action, 0 Services). Sostituisce due documenti fusi che citavano `UploadMediaAction`, `ProcessMediaAction`, `DeleteMediaAction`, `MediaCollections`, `MediaItem`, `CollectionResource`: **nessuno esiste** ([audit P1-6](./audits/media-audit.md#p1-6--documentazione-che-contraddice-il-codice)). Scopo: [purpose.md](./purpose.md).

## Componenti reali

| Strato | Elementi |
|---|---|
| Modelli | `Media` (estende `Spatie\MediaLibrary\MediaCollections\Models\Media`), `MediaConvert`, `TemporaryUpload` (connessione `media`, `MassPrunable` senza `prunable()`), `BaseModel` |
| Provider | `MediaServiceProvider`, `EventServiceProvider`, `RouteServiceProvider` (route `web`/`api` vuote) |
| Filament | `MediaResource` (+ `Co

### `bmad/audits/media-audit.md` — Audit approfondito — Media


# Audit approfondito — Media

## Metodo

Source-first (2026-11-16): inventario filesystem, `rg` su policy/marker/label,
lettura purpose esistente, PHPStan globale Modules già a 0 errori. Nessuna UI
inventata. Pest dichiarato solo se eseguito.

## Inventario misurato

| Area | Conteggio |
|---|---:|
| PHP in `app/` | 127 |
| Test PHP | 47 |
| Models (`app/Models/*.php`) | 4 |
| Policy files (approx) | 8 |
| Resource Filament | 3 |
| Actions | 51 |
| Services | 0 |

### `bmad/decision-log.md` — Decision log — Media


# Decision log — Media

## Formato

- **Data:** YYYY-MM-DD
- **Decisione:** Breve descrizione della decisione presa
- **Stato:** PROPOSTA, APPROVATA, RIFIUTATA, OBSOLETA
- **Impatto:** Alto/Medio/Basso
- **Alternatives considerate:** Elenco delle alternative valutate
- **Conseguenze:** Implicazioni della decisione

## Registro delle decisioni

### 2026-09-29
**Decisione:** [Esempio: Utilizzare Filament Widget invece di Livewire per i componenti di UI]
**Stato:** APPROVATA
**Impatto:** Alto
**Alternatives considerate:** 
- Mantenere Livewire

### `bmad/piano-miglioramento.md` — Piano di miglioramento — Media


# Piano di miglioramento — Media

Derivato dall'[audit](./audits/media-audit.md).

## P0

1. Bonificare marker/conflict se presenti (ora: 0).
2. Chiudere policy troppo permissive (`return true` ≈ 2) con matrice ruolo×ability.
3. Blocchi sicurezza runtime (auth panel, mass assignment, export) con test negativi.

## P1

1. Portare Services (0) ad Actions Queueable dove applicabile.
2. Alzare copertura test (attuale 47 test / 127 app PHP).
3. Allineare Filament (resources=3) a XotBase* e traduzioni Lang.
4. Spezzare dipendenze inverse verso verticali peer se rilevate con `rg`.

## P2


### `dry-kiss-analysis.md` — 🐄 DRY & KISS Analysis - Media

# 🐄 DRY & KISS Analysis - Media

**Data:** [DATE] | **Status:** ✅

## 📊 Struttura
Models: 8 | Resources: 3 | Services: 2 | Actions: 17 | Docs: 83

## 🎯 Score: 7/10 🟢 **BUONO**

## ✅ PUNTI DI FORZA
- BaseModel: 75→44 LOC ✅
- Spatie Media integration ⭐
- Actions pattern buono (17)

## ⚠️ MIGLIORAMENTI
1. **Resources** (3): Helpers (~60 LOC)
2. **17 Actions + 2 Services**: Bilanciamento OK
3. **Docs** (83): Gestibili

## 🚀 PIANO

### `git-conflict-resolution-31.md` — Audit collisioni Git committate in bashscripts


# Audit collisioni Git committate in bashscripts

Risoluzione deterministica per singolo blocco: lato non vuoto, superset, metadata `updated` più recente, quindi HEAD come spareggio conservativo.

| File | Blocchi | Decisioni | SHA-256 prima → dopo |
|---|---:|---|---|
| `laravel/Modules/Media/docs/code-quality-improvement-report.md` | 1 | shorter_tiebreak=1 | `dd69871c8241` → `1753fade1da4` |

### `performance-optimization.md` — Performance Optimization — Module **Media**


# Performance Optimization — Module **Media**

## Ottimizzazioni Applicate

### 1. On-Demand Loading (principale)

**Prima**: Bootstrap caricava tutte le rules (50K+ token)
**Dopo**: Carico solo what's needed (~2K startup)

\`\`\`diff
- 150+ rules embeddate in AGENTS.md
+ 0 rules embeddate — tutte on-demand
\`\`\`

### 2. Cache Esterna al Repo

\`\`\`diff
- .cache/ (8KB nel repo)
+ ~/.cache/qmd-cache/ (fuori da git)

### `project-structure.md` — Project Structure — Module **Media**


# Project Structure — Module **Media**

## Directory Structure

\`\`\`
./laravel/Modules/Media/docs/
├── wiki/                          # Knowledge base locale (LLM Wiki)
│   ├── index.md                  # Master catalog
│   ├── log.md                    # Activity log
│   ├── concepts/                 # Topic/theme pages
│   ├── entities/                 # Organization/person pages
│   ├── rules/                    # ⚠️ 151+ regole progettuali
│   │   ├── 00-index.md          # Indice regole
│   │   ├── 00-TRIGGER_MAP.md    # Trigger map (link a globale)
│   │   └── *.md                 # Regole specifiche modulo
│   ├── skills/                   # Skill progettuali
│   │   ├── index.md
│   │   └── *.md
│   ├── commands/                 # Comandi progettuali

### `quality-analysis.md` — Quality Analysis Report - Media Module

# Quality Analysis Report - Media Module
**Date**: [DATE]
**Status**: ✅ **ILLUMINATED** - PHPStan Level 10 PASS

---

## Aggiornamento verifica 2026-07-01

- **PHPStan** (`level: max`): **0 errori** confermati, incluso `Http/Requests/CreateTemporaryUploadFromDirectS3UploadRequest.php:60` (il presunto errore "Cannot instantiate class using mixed" di un run precedente era un falso positivo da OOM parziale; il codice usa già `class-string<Media>` + `@var Media $mediaModel`).
- **PHPMD**: rimossa dead code (variabili/proprietà mai lette): `Actions/SaveAttachmentsAction.php::executeOLD()` (metodo legacy non referenziato con `dddx()` di debug, rimosso), `Actions/S3/UploadFileAction.php` (`$acl` ora riusato), `Actions/Video/ConvertVideoByConvertDataAction.php` (`$msg` ora loggato), `Filament/Clus

### `queueable-actions.md` — Queueable Actions — Media Module Doctrine


# Queueable Actions — Media Module Doctrine

> The full doctrine lives in `Modules/Xot/docs/queueable-actions.md`.
> This module follows the same rules.

## Rules

1. Every class under `app/Actions/` is a [Spatie Laravel Queueable Action](https://github.com/spatie/laravel-queueable-action).
2. The only public entry point is `execute()`.
3. No repository pattern — no `*Repository` classes, no repository injection.
4. No inline `new ...Action` or `new ...Repository` in constructor default parameters.
5. Retire files by renaming with `.old` suffix; do not `rm` and do not create `archive/` directories.
6. YAGNI: reuse existing code, prefer stdlib/native Laravel, keep it minimal.

## Example

```php
<?php


### `roadmap/chaos-readiness-02.md` — Media Chaos Readiness - 2026-03-02


# Media Chaos Readiness - 2026-03-02

## Scope
- FFMpeg export flow resilience.

## Completed
- Reworked video conversion action to guard exporter API availability.
- Verified `Modules/Media` passes PHPStan.

## Next Chaos Steps
- Simulate unsupported exporter methods and assert controlled exception path.
- Add chaos test for broken media conversion format class.

### `testing-guidelines.md` — Media Module - Testing Guidelines

# Media Module - Testing Guidelines

## Testing Framework Requirements

### Environment Configuration
All tests MUST use `.env.testing` configuration:
```env
APP_ENV=testing
DB_CONNECTION=sqlite
DB_DATABASE=<nome progetto>_data_test
FILESYSTEM_DISK=local
MEDIA_DISK=local
```

### Pest Framework Usage
All tests MUST be written in Pest format. Convert any PHPUnit tests to Pest syntax.

## Business Logic Test Coverage

### 1. Media Management Tests

### `troubleshooting.md` — Troubleshooting

# Troubleshooting

---

<!-- Merged from TROUBLESHOOTING.md, which collided with this file on case-insensitive filesystems. -->

---
title: "Troubleshooting Guide — Media Module"
module: "Media"
type: operations
tags: [troubleshooting, errors, debugging]
last_updated: 2026-07-28
---

# Troubleshooting Guide — Media Module

**Last updated:** 2026-07-28

Systematic error resolution for file upload, storage, processing, and permissions issues.
