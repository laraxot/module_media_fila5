---
title: "Media: bonifica docs .md (convenzioni, duplicati, template)"
type: story
status: done
module: Media
epic: docs-second-brain
story_id: docs-zen-conventions-media
created: 2026-11-25
updated: 2026-11-25
qmd: "media docs bonifica kebab-case frontmatter qmd duplicati md5 template fabbricati stub gitkeep-Modules fusione collisioni"
related:
  - ../../../../Xot/docs/bmad/stories/docs-zen-conventions-swarm.story.md
---
# Media: bonifica docs `.md`

## Context and Problem Statement

Il rumore in `docs/` (copie esatte, varianti `_`/MAIUSCOLO/`-2`, stub generati, template di prodotto
generici) degrada QMD e confonde gli agenti. Obiettivo: una copia canonica per contenuto, nomi kebab,
frontmatter con `title` + `qmd` ovunque, link aggiornati.

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

Parte della lane F della story ombrello
[docs-zen-conventions-swarm](../../../../Xot/docs/bmad/stories/docs-zen-conventions-swarm.story.md).

## Perche'

Il rumore in `docs/` (copie esatte, varianti `_`/MAIUSCOLO/`-2`, stub generati, template di prodotto
generici) degrada QMD e confonde gli agenti. Obiettivo: una copia canonica per contenuto, nomi kebab,
frontmatter con `title` + `qmd` ovunque, link aggiornati.

## Prima / Dopo

| Metrica | Prima | Dopo |
|---|---:|---:|
| file .md | 639 | 472 |
| copie esatte (md5) oltre la prima | 84 | 10 |
| nomi con data | 0 | 0 |
| nomi non kebab | 68 | 0 |
| senza frontmatter | 6 | 0 |
| senza `qmd` | 15 | 0 |
| annidamenti generati | 0 | 0 |

Le copie esatte residue sono solo tra file `*.story.md` (non eliminabili per regola).

## Cosa e' stato eliminato / fuso e perche'

| Causa | File |
|---|---:|
| cfg-template | 25 |
| dirmap-nearcopy | 20 |
| fused | 25 |
| md5-dup | 56 |
| stub-gitkeep | 14 |
| stub-gitkeep+content-in | 4 |
| subsumed | 23 |
| subsumes-dst(replaced) | 1 |

- `cfg-template`: template di prodotto generici (roadmap/strategy/sprint/user-research/launch/confidence/tech-spec)
  senza alcun identificatore reale del modulo (verifica automatica token CamelCase/backtick/snake contro `app/`, `database/`, `config/`, `routes/`).
- `stub-gitkeep*`: stub generati che puntano a `../../../Themes/docs/shared-components/.gitkeep-Modules` (inesistente);
  se contenevano testo reale questo era gia' presente nella copia pulita.
- `md5-dup`: copie byte-identiche; canonica = nome kebab senza suffisso `-N`, fuori da `llm-wiki/`/`bmad/` quando conoscenza generale.
- `fused`/`subsumed`: collisioni `_`/MAIUSCOLO/`-N` sul nome kebab: se contenute nell'altra eliminate, altrimenti
  i paragrafi unici sono stati accodati sotto `## Contenuto fuso da <file>`.
- Rinomine: 4.

## Note specifiche Media

- `wiki/_integration/` era una copia quasi identica di `_integration/` (differiva solo per `issues: []`/`discussions: []`):
  rimossa, `_integration/` resta canonica (e' quella linkata da `bmad/index.md` e dall'indice Notify).
- Redirect link: `roadmap.md` (template) → `development/roadmap.md`; `competitors.md` (stub) → `_integration/competitors.md`.
- `contracts/save-attachments-action.md` e `contracts/strip-image-metadata-action.md`: frontmatter con chiavi duplicate
  e escape YAML invalido (`"Modules\Media..."`), rimosso il secondo blocco duplicato.
- Link non aggiornati per lock attivo Notify: `laravel/Modules/Notify/docs/ai-agents/project-docs-index.md`
  (+ ~10 file Notify `modelli-factory-seeder-analisi*`, `implementazione-completa-finale*`) citano
  `Media/docs/roadmap.md`, `competitors.md`, varianti `_`. Da ripassare a lock Notify rilasciato.

## Casi lasciati in dubbio

- story duplicate identiche (non toccate): stories/01.Media-phpstan-fix.story.md | stories/01.media-phpstan-fix.story.md
- story duplicate identiche (non toccate): stories/08-services-to-actions-media.story.md | stories/services-to-actions-media.story.md
- story duplicate identiche (non toccate): stories/continuation-.story.md | stories/continuation-11.story.md | stories/continuation-2.story.md | stories/continuation.story.md
- story duplicate identiche (non toccate): stories/media-docs-conflict-marker-cleanup-.story.md | stories/media-docs-conflict-marker-cleanup-2.story.md
- story duplicate identiche (non toccate): stories/media-phpstan-swarm-15-pest-uses-group.story.md | stories/media-phpstan-swarm-pest-uses-group.story.md
- story duplicate identiche (non toccate): stories/media-quality-gate-.story.md | stories/media-quality-gate-04.story.md | stories/media-quality-gate-2.story.md | stories/media-quality-gate.story.md

## Gate

Solo file `.md` sotto `docs/`: PHPStan/Pint/Pest non applicabili (skip documentato); PHPStan gia' 0.
Misura con `measure.py` (md5, regex nomi, `yaml.safe_load` frontmatter). Link rotti verso file rinominati/rimossi
riscritti nei docs di moduli non bloccati; riferimenti nei moduli con lock attivo segnalati sopra.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).
