# Manuali Gdpr — indice

Scopo del modulo: consensi cookie e privacy, prova del consenso,
finalità di trattamento, eventi, profilo privacy e cancellazione
account. Pannello Filament `gdpr/admin` (provider in `module.json`).

Tipi di utente che interagiscono davvero:
- Utente normale (anche ospite): banner cookie, registrazione,
  profilo e cancellazione account. Vedi [user.md](user.md).
- Admin: gestisce consensi, trattamenti, profili ed eventi nel
  pannello. Vedi [admin.md](admin.md).
- Superadmin: nessuna funzione aggiuntiva nel modulo; vedi
  [superadmin.md](superadmin.md).

Accesso: il modulo non definisce ruoli propri nel codice verificato
(nessuna cartella `app/Policies`, nessun riferimento a superadmin):
chi entra nel pannello `admin` lo decide la base ospitante con il
modulo User. Admin e superadmin qui sono quindi i ruoli della base,
non permessi inventati dal modulo.

Screenshot reali già in repo: `docs/manuals/assets/gdpr-*.webp`
(login, dashboard, consents, treatments, profiles, events, setting,
profile) con manifesto `docs/manuals/screenshots.json`, catturati
il 2026-12-01 su istanza di prova. Il manuale esistente
`manuale-utente.md` resta la fonte estesa.
