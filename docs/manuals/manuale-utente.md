---
title: "Manuale utente — Media"
document_type: guide
type: user-manual
status: active
module: Media
created: 2026-11-23
updated: 2026-12-28
qmd: "manuale utente media file allegati conversioni caricamenti temporanei"
---

# Manuale utente — Media

## Scopo

Media conserva i file caricati nelle schermate degli altri moduli: allegati, immagini, video. Il pannello serve a
ritrovarli, scaricarli, convertire i video in WebM e controllare i caricamenti rimasti a metà. Non c'è una pagina
pubblica di Media, e un file si carica dalla scheda a cui appartiene, non da qui.

## Accesso

1. Apri `/media/admin/login`.
2. Scrivi **Email** e **Password**; «Mostra password» fa vedere ciò che hai digitato.
3. Premi **Accedi**. Se hai perso la password usa «Hai smarrito la password?».

![Pagina di accesso con email, password e pulsante Accedi](assets/media-login.webp)

*Figura: accesso al pannello — schermata reale del 28 dicembre 2026 (`/media/admin/login`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

Dopo l'accesso si apre la **Dashboard**: un riquadro per ogni sezione del pannello, le stesse del menu a sinistra.
Le voci che non vedi dipendono dai permessi del tuo account.

![Dashboard del pannello Media con i riquadri delle sezioni](assets/media-dashboard.webp)

*Figura: pagina iniziale del pannello Media — schermata reale del 28 dicembre 2026 (`/media/admin`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

## Media: i file

Per ogni file: nome, nome del file, formato, dimensione, collezione, a che cosa è collegato e quando è stato caricato.
**Filtra** restringe per collezione e formato; l'icona a colonne mostra disco, ordine e identificativi.

![Elenco dei file con nome, formato, dimensione e collezione](assets/media-elenco.webp)

*Figura: elenco dei file — schermata reale del 28 dicembre 2026 (`/media/admin/media`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

Le icone a inizio riga: **vedi** la scheda, **apri il file** in un'altra finestra, **scarica**. Nel menu con i tre puntini
ci sono **Converti in WebM** (solo per i video) ed **Elimina**, che chiede conferma.

![Scheda di un video con il riquadro Converti in WebM e i dati del file](assets/media-dettaglio.webp)

*Figura: dettaglio di un file video — schermata reale del 28 dicembre 2026 (`/media/admin/media/{record}`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

Per convertire un video:

1. Apri la scheda del video.
2. Nel riquadro **Converti in WebM** premi **Avvia la conversione**.
3. Aspetta: la percentuale mostra l'avanzamento. L'originale resta dov'è.

Il riquadro non compare per immagini e documenti. La conversione richiede FFmpeg sul server; per questo manuale il
pulsante non è stato premuto, quindi il risultato non è provato.

La modifica cambia i dati registrati (nome, formato, collezione), non il contenuto del file.

![Modulo di modifica dei dati di un file](assets/media-modifica.webp)

*Figura: modifica dei dati di un file — schermata reale del 28 dicembre 2026 (`/media/admin/media/{record}/edit`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

## Conversioni media

Le conversioni con formato, codec e avanzamento. L'icona con la freccia circolare **riavvia la conversione** da zero.

![Elenco delle conversioni con formato, codec e avanzamento](assets/media-conversioni.webp)

*Figura: elenco delle conversioni — schermata reale del 28 dicembre 2026 (`/media/admin/media-converts`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

![Modulo di creazione di una conversione con le sezioni Codifica e Qualità e dimensioni](assets/media-conversione-crea.webp)

*Figura: creazione di una conversione — schermata reale del 28 dicembre 2026 (`/media/admin/media-converts/create`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

## Caricamenti temporanei

File arrivati sul server ma non ancora collegati a una scheda. Se qualcuno dice «ho caricato ma non c'è», cercalo qui: di
solito il modulo è stato chiuso prima di salvare. In quel caso va ricaricato dalla scheda giusta.

![Elenco dei caricamenti temporanei con nome, dimensione e stato](assets/media-caricamenti-temporanei.webp)

*Figura: caricamenti temporanei — schermata reale del 28 dicembre 2026 (`/media/admin/temporary-uploads`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

## Impostazioni (solo super-admin)

1. **Dimensione massima allegati (KB)**: oltre questo peso il caricamento viene rifiutato.
2. **Tipi di file ammessi**: scrivi un tipo, per esempio `application/pdf`, e premi Invio; la crocetta lo toglie.
3. Premi **Salva**.

![Impostazioni con dimensione massima e tipi di file ammessi](assets/media-impostazioni.webp)

*Figura: impostazioni degli allegati — schermata reale del 28 dicembre 2026 (`/media/admin/setting`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

La voce **Diagnostica** (prove S3 e AWS) si vede solo in ambiente locale (`app()->isLocal()`): in produzione non esiste.

## Chi può fare cosa

Ricavato dal codice, non da un collaudo per ruolo.

| Chi | Che cosa |
|---|---|
| Ospite | Vede solo la pagina di accesso. |
| Utente con permessi | Carica e consulta allegati nelle schede degli altri moduli (`media.*`, `media_convert.*`, `temporary_upload.*`). |
| Admin del modulo (`media::admin`) | Usa il pannello; vede i record propri e quelli dei colleghi dello stesso gestore (`ScopeRecordsToViewerAction`). |
| Super-admin | Vede tutto e cambia le impostazioni. |

## Se qualcosa va male

- «Ho caricato il documento ma non c'è»: chiedi in quale scheda e a che ora, poi cerca il nome in **Caricamenti temporanei** e
  infine in **Media**.
- Non vedi il file di un altro gestore: è voluto, l'elenco mostra solo i tuoi record e quelli dei colleghi del tuo gestore.
- Una conversione dura molto: leggi stato ed errore prima di rilanciarla; i video lunghi richiedono tempo.
- File troppo grande o di tipo non ammesso: il caricamento viene rifiutato; controlla le impostazioni qui sopra.
- «Accesso non consentito» aprendo la creazione di un file o di un caricamento temporaneo: è voluto, si caricano dalle schede.

## Tastiera, zoom e telefono

Il pannello deve potersi usare anche solo con **Tab** e **Invio** e con lo zoom del browser (Ctrl e +). Se un
pulsante non si raggiunge o non si legge, segnala pagina e passo: è un difetto da correggere, non un tuo errore.

## Altri manuali e codice

[Indice](index.md) · [Manuale per attori](../manuale-uso-attori.md) ·
[Risorsa Media](../../app/Filament/Resources/MediaResource.php) · [Impostazioni](../../app/Filament/Pages/SettingPage.php) ·
[Policy](../../app/Models/Policies/MediaBasePolicy.php)
