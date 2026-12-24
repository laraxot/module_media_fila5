# Media — manuale admin

Scopo: libreria file ordinata, conversioni funzionanti e nessun
upload orfano.

Accesso: pannello Filament della base, sezione Media.

Operazioni (risorse reali):
1. Media (MediaResource): cerca per nome/tipo, apri il dettaglio,
   verifica metadati e collegamenti.
2. Conversioni (MediaConvertResource): stato delle conversioni
   immagine/video; una conversione fallita va letta, non ignorata.
3. Upload temporanei (TemporaryUploadResource): file caricati e
   non ancora collegati; sono il primo posto dove guardare se un
   utente dice «ho caricato ma non c'è».
4. Dashboard e SettingPage: stato e impostazioni esposte.
5. Documenti e firma: stanno in Media; non cercare un modulo
   Document separato.

Cosa non puoi fare: cambiare credenziali storage/S3 dal pannello
(configurazione server), recuperare file cancellati fisicamente
fuori dal modulo.

Errori frequenti: conversione video lunga scambiata per bloccata;
upload temporaneo scaduto prima del salvataggio del form.

Screenshot da catturare: elenco MediaResource (admin, file
sintetici), dettaglio media con conversioni, elenco
TemporaryUploadResource, SettingPage. Nessuno screenshot Media
reale in repo.
