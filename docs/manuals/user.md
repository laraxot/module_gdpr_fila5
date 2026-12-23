# Gdpr — manuale utente normale

Scopo: dare, negare e revocare i consensi e gestire i propri dati.

Accesso: nessuna sezione autonoma; interagisci nel banner cookie,
in registrazione e nella pagina profilo dell'applicazione ospitante.

Operazioni:
1. Banner cookie: accetta o rifiuta le categorie proposte; la scelta
   viene registrata come consenso con prova (modelli Consent/Event).
2. Registrazione: compila i consensi richiesti dal modulo
   (`lang/it/register.php`, `consent_form.php`).
3. Profilo privacy: rivedi i consensi dati e revocali
   (`lang/it/profile.php`).
4. Cancellazione account: percorso `/{lang}/account/delete`,
   richiede login e secondo fattore (MFA); non cancella fisicamente:
   soft-delete, revoca consensi e token, audit trail
   (`routes/web.php`, DeleteAccountAction).

Cosa non puoi fare: vedere consensi di altri, modificare finalità di
trattamento, entrare nel pannello `gdpr/admin`.

Errori frequenti: cancellazione bloccata se MFA non completata;
consenso non salvato se il banner viene chiuso senza scelta.

Screenshot reali: `assets/gdpr-profile.webp`,
`assets/gdpr-profile-delete-account.png`, `assets/gdpr-login.webp`.
Da catturare: banner cookie da ospite (home pubblica, senza login)
e revoca consenso dal profilo (utente normale con consenso attivo).
