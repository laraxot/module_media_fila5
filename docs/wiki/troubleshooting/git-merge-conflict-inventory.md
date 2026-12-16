---
issues: []
discussions: []
title: "Git Conflict Inventory"
module: "Media"
type: concept
tags: [git, merge, conflict, inventory]
created: 2026-07-14
<<<<<<< HEAD
updated: 2026-07-14
=======
updated: 2026-12-16
>>>>>>> laraxot/dev
qmd: "git merge conflict inventory"
related:
  - "./webm.md"
---
# Git Conflict Inventory

<<<<<<< HEAD
- Date: 2026-04-28
- Owner: Modules/Media
- Files with conflict markers: 1

## Files

- docs/wiki/README.md

## Notes

- Inventory generated from `rg -l "^(<<<<<<<|=======|>>>>>>>)"`.
=======
- Date: 2026-12-16
- Owner: Modules/Media
- Files with conflict markers: 0 (`rg -l '^<<<<<<<' laravel/Modules/Media`)

## Files

_(nessuno)_

## Notes

- Inventory generated from `rg -l '^<<<<<<<'`.
- Pass 2026-12-16: docs ADR/story path e Action `Get*` (non `Resolve*`) preferiti da HEAD; `superseded/config.php` resta `return []`.
>>>>>>> laraxot/dev
- Use this list as a volatile coordination map; re-open each file before editing because other agents may resolve items in parallel.