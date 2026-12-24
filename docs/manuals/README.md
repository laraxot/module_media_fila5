# Manuali Media — indice

Scopo: file, documenti e firma, upload, immagini, video, storage
S3/CDN e libreria media. Documenti e firma stanno dentro Media,
mai in un modulo separato.

Tipi di utente:
- Utente normale: carica e scarica file dentro le schermate
  dell'applicazione ospitante. Vedi [user.md](user.md).
- Admin: gestisce libreria, conversioni e upload temporanei.
  Vedi [admin.md](admin.md).
- Superadmin: nessuna funzione aggiuntiva nel modulo.
  Vedi [superadmin.md](superadmin.md).

Accesso: il modulo non definisce ruoli propri nel codice verificato
(nessuna cartella `app/Policies`, nessun riferimento a superadmin):
chi entra nel pannello `admin` lo decide la base ospitante con il
modulo User. Admin e superadmin qui sono quindi i ruoli della base,
non permessi inventati dal modulo.

Screenshot: solo `docs/manuals/assets/front-office-home.png`,
superficie condivisa, non una schermata Media. Da catturare: vedi
manuali.
