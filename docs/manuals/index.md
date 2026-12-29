---
title: "Manuale Media"
type: manuals-index
status: active
module: Media
audience: utente, amministratore, super-admin, agente AI
created: 2026-12-26
updated: 2026-12-29
issues: [1337, 1290]
qmd: "manuale media indice ingresso pannello ruoli menu problemi"
---

# Manuale Media

Media gestisce **file e allegati**: caricamenti, libreria, conversioni di immagini e video. Lavora dentro le schermate degli altri moduli e non è un archivio pubblico.

## In breve

- **Dove**: pannello `/media/admin`, accesso da `/media/admin/login`
- **Per chi**: amministratori; l'utente carica i file nei moduli dell'applicazione
- **Non fa**: non ha pagine web o API proprie; credenziali di storage, S3 e CDN si configurano sul server

## Cosa vuoi fare?

| Voglio… | Vai a |
|---|---|
| Allegare un file a una pratica | usa il campo allegato del modulo e aspetta la fine del caricamento prima di salvare |
| Ritrovare un file caricato | [Un file non si trova: passo passo](#un-file-non-si-trova-passo-passo) |
| Convertire un video o un'immagine | [Conversioni](manuale-utente.md#conversioni-media) |
| Cambiare dimensione o formati ammessi | [Impostazioni](manuale-utente.md#impostazioni-solo-super-admin) |

## Chi può fare cosa

| Chi sei | Cosa puoi fare |
|---|---|
| Ospite | Nessuna gestione dei file |
| Utente dell'applicazione | Carica, sostituisce e scarica allegati nelle proprie schermate. Non vede i file di altri |
| Chi ha i permessi `media.*`, `media_convert.*`, `temporary_upload.*` | Le sole azioni corrispondenti al permesso |
| `media::admin` | Entra nel pannello e supera le policy del modulo. Le liste restano limitate ai record che può vedere |
| `super-admin` | Tutto, comprese dimensione massima e tipi ammessi |

Le liste mostrano a ciascuno i propri record e quelli dei colleghi dello stesso gestore. Il super-admin li vede tutti.

## Voci del pannello

| Voce del menu | A cosa serve | Codice |
|---|---|---|
| Media | Libreria: cerca, visualizza, scarica, converti, elimina | [MediaResource](../../app/Filament/Resources/MediaResource.php) |
| Conversioni media | Conversioni con formato, codec e avanzamento | [MediaConvertResource](../../app/Filament/Resources/MediaConvertResource.php) |
| Caricamenti temporanei | File caricati ma non ancora collegati a un record | [TemporaryUploadResource](../../app/Filament/Resources/TemporaryUploadResource.php) |
| Impostazioni | Dimensione massima in KB e tipi MIME ammessi | [SettingPage](../../app/Filament/Pages/SettingPage.php) |

«Diagnostica AWS» e «Prova S3» esistono solo in ambiente locale: in produzione non compaiono.

## Un file non si trova: passo passo

Esempio con dati finti: un utente dice «ho caricato il documento ma non c'è».

1. Chiedi in quale schermata lo ha caricato e a che ora.
2. Apri **Caricamenti temporanei** e cerca il nome: un caricamento può scadere prima che il modulo venga salvato.
3. Se non c'è, apri **Media** e cerca per nome o tipo. Un file di un altro gestore non compare.
4. Se è un video o un'immagine da convertire, apri **Conversioni media** e leggi il dettaglio.
5. Se il messaggio parla di dimensione o formato, i limiti li cambia il super-admin.

## Se qualcosa non va

| Cosa vedi | Perché | Cosa fare |
|---|---|---|
| «Ho caricato ma non c'è» | Spesso il modulo è stato salvato prima della fine del caricamento | Segui il passo passo qui sopra |
| Non vedi il file di un altro gestore | È voluto | Chiedi a chi appartiene a quel gestore o al super-admin |
| Conversione ferma da tanto | I video lunghi richiedono tempo | Leggi la percentuale nell'elenco prima di rilanciare |
| Formato rifiutato | Conta il tipo MIME, non l'estensione del nome | Verifica i tipi ammessi in Impostazioni |
| Allegato eliminato | Il file può non esistere più su disco | Serve un backup, fuori da questo modulo |

## Limiti e stato delle prove

- Le 9 schermate del manuale completo sono del 28 dicembre 2026, prese da super-admin su un'istanza di prova con dati sintetici; date, rotte e impronte in [screenshots.json](screenshots.json). Si rifanno con `node bin/capture-manuals.cjs Media`. La conversione di un video non è stata provata.
- Alcune operazioni richiedono servizi esterni configurati, come S3, CDN o FFmpeg.
- Prova per ruolo e prova di accessibilità non ancora eseguite.

## Dove guardare nel codice

Percorsi dalla radice del repository, utili anche agli agenti AI.

- `laravel/Modules/Media/app/Models/Policies/MediaBasePolicy.php`: chi supera i permessi
- `laravel/Modules/Media/app/Models/TemporaryUpload.php`: caricamenti temporanei
- `laravel/Modules/Xot/app/Actions/User/ScopeRecordsToViewerAction.php`: regola che limita le liste a chi guarda

## PDF derivato

`manuale-utente.pdf` in questa cartella e' rigenerato il 2026-12-28 da `manuale-utente.md` con `bin/build-manuals-pdf.py` (base dev 22509b2a0e, sha256 fonte: 1d68f05c79013f9b7f1769835cdcb8dcdcddf9ab4a6bdd77484a658a73008403); la fonte canonica resta il Markdown.

## Pagine confluite qui

Il 2026-12-28 (#1337) i contenuti ancora validi di `README.md`, `user.md`, `admin.md`, `superadmin.md`, `user-manual.md` sono stati riuniti in questa pagina. I testi originali si leggono con
`git show 6d27d611d0:<percorso del file>`.

Il 2026-12-29 (#1314) sono state tolte le pagine modello tornate con la sincronizzazione dei moduli (nessuna schermata, ruoli di altri progetti): elenco e testi in `docs/qualita/audits/documenti-consolidati-nelle-raccolte.csv`.

---

[Tutti i manuali](../../../../../docs/manuals/index.md) · [Regole dei file Markdown](../../../../../docs/agenti-e-operazioni/rules/convenzione-file-md-rule.md)
