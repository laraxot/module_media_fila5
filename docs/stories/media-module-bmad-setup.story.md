---
type: epic-story
title: Media Module BMAD Setup
status: ready-for-dev
links:
  github_issue: 0
  module: Media
qmd: "media bmad setup story"
---
# Media Module BMAD Setup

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

## Overview
Initial BMAD documentation setup for the Media module.

## Acceptance Criteria
- [ ] All BMAD docs created in `Modules/Media/docs/`
- [ ] decision-log.md updated
- [ ] PHPStan passes on Media module
- [ ] Pint --dirty passes

## Notes
Module has 2 Controllers and 4 Service directories that may need refactoring.

### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).
