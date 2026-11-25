---
title: "media-docs-conflict-marker-cleanup-.story.md (alias)"
status: superseded
superseded_by: "./media-docs-conflict-marker-cleanup.story.md"
type: alias
updated: 2026-11-25
qmd: "media docs conflict marker cleanup story md alias superseded exact-dup boy-scout"
---
# Alias (superseded)

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

Canonico: [`./media-docs-conflict-marker-cleanup.story.md`](./media-docs-conflict-marker-cleanup.story.md).

Questo path resta solo per link storici; non aggiungere contenuto qui.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).
