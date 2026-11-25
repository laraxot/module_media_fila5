---
title: "quality-gates-phpstan-swarm-.story.md (alias)"
status: superseded
superseded_by: "./quality-gates-phpstan-swarm.story.md"
type: alias
updated: 2026-11-25
qmd: "quality-gates-phpstan-swarm-.story alias superseded near-dup"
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

Canonico: [`./quality-gates-phpstan-swarm.story.md`](./quality-gates-phpstan-swarm.story.md).


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).
