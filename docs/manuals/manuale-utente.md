---
title: "Manuale utente — Pannello Gdpr"
document_type: guide
status: active
module: Gdpr
updated: 2026-12-28
qmd: "manuale utente gdpr pannello admin consensi trattamenti eventi"
---

# Manuale utente — Pannello Gdpr

Questo manuale descrive il pannello del modulo **Gdpr**, su `/gdpr/admin`. Ogni schermata è una cattura reale,
con data e rotta nella didascalia e la sua impronta in `screenshots.json`. I dati nelle immagini sono inventati.
Quando un passo è ricavato dal codice e non è stato provato, è scritto.

## Scopo

Serve a dimostrare chi ha dato quale consenso, quando e per quale motivo. Il pannello raccoglie i trattamenti (i motivi
per cui si usano i dati), i consensi, gli eventi e i profili privacy. Nel sito pubblico il modulo mostra il banner dei
cookie e gestisce la cancellazione dell'account.

## Accesso

Pagina di accesso: `/gdpr/admin/login`. I ruoli `gdpr::admin` e `super-admin`
superano i controlli del modulo; gli altri account entrano solo con i permessi
assegnati (`consent.*`, `treatment.*`, `profile.*`, `event.*`) e vedono solo le
sezioni permesse. Le **Impostazioni** restano del solo `super-admin`.

![Pagina di accesso al pannello Gdpr con email e password](assets/gdpr-login.webp)

*Figura: pagina di accesso — schermata reale del 28 dicembre 2026 (`/gdpr/admin/login`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

1. Scrivi **Email** e **Password**. **Mostra password** fa vedere quello che stai scrivendo.
2. Spunta **Ricordami** solo su un dispositivo tuo.
3. Premi **Accedi**.

Se hai dimenticato la password usa **Hai smarrito la password?**. Se entri ma non vedi una voce di menu, il tuo account
non ha il permesso per quella sezione: chiedilo a chi gestisce i ruoli.

## Dashboard

Rotta: `/gdpr/admin`.

![Dashboard del pannello Gdpr con i collegamenti alle sezioni](assets/gdpr-dashboard.webp)

*Figura: dashboard — schermata reale del 28 dicembre 2026 (`/gdpr/admin`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

La **Panoramica pannello** porta a ogni sezione. Le stesse voci sono nel menu, con il numero di elementi.

## Come usare gli elenchi

Gli elenchi funzionano tutti allo stesso modo:

- **Cerca** filtra mentre scrivi; **Filtra** apre i filtri; l'icona a colonne sceglie quali colonne vedere;
- all'inizio di ogni riga ci sono le icone delle azioni: passaci sopra per leggerne il nome;
- le caselle a sinistra selezionano più righe insieme;
- il pulsante verde in alto a destra crea un nuovo elemento.

Nei moduli i campi con l'asterisco sono obbligatori: se ne manca uno il salvataggio si ferma e l'errore compare sotto
il campo.

## Registro trattamenti

Rotta: `/gdpr/admin/treatments`.

![Registro trattamenti con stato, obbligatorietà e versione](assets/gdpr-treatments-list.webp)

*Figura: registro trattamenti — schermata reale del 28 dicembre 2026 (`/gdpr/admin/treatments`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Un trattamento è un motivo per cui si usano i dati, per esempio le comunicazioni commerciali. Va creato prima di
raccogliere i consensi che lo riguardano.

![Modulo per creare un trattamento](assets/gdpr-treatments-create.webp)

*Figura: creazione di un trattamento — schermata reale del 28 dicembre 2026 (`/gdpr/admin/treatments/create`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

1. Premi **Crea trattamento**.
2. Scegli se è **Attivo** e se è **Obbligatorio**.
3. Scrivi **Nome** e **Descrizione**; se c'è un documento, indica versione e link.
4. In **Peso** metti un numero.
5. Premi **Salva**.

## Consensi

Rotta: `/gdpr/admin/consents`.

![Elenco dei consensi con trattamento, interessato e data](assets/gdpr-consents-list.webp)

*Figura: elenco dei consensi — schermata reale del 28 dicembre 2026 (`/gdpr/admin/consents`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Ogni riga è un consenso: per quale trattamento, di quale persona e quando. La persona è indicata con un codice (**ID
interessato**) e non con il nome. Di solito i consensi li registra il sistema: eliminarne uno a mano significa perdere
una prova.

## Eventi privacy

Rotta: `/gdpr/admin/events`.

![Elenco degli eventi privacy con trattamento e azione](assets/gdpr-events-list.webp)

*Figura: eventi privacy — schermata reale del 28 dicembre 2026 (`/gdpr/admin/events`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

È la storia di ciò che è successo ai consensi. L'indirizzo IP non compare nell'elenco per scelta. Non modificare né
eliminare gli eventi: sono la prova da conservare.

## Profili privacy

Rotta: `/gdpr/admin/profiles`.

![Elenco dei profili privacy con nome e data](assets/gdpr-profiles-list.webp)

*Figura: profili privacy — schermata reale del 28 dicembre 2026 (`/gdpr/admin/profiles`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

I profili delle persone, con nome completo e data. Le altre colonne si accendono dall'icona a colonne.

## Il tuo account

Rotta: `/gdpr/admin/profile`.

![Pagina del proprio account nel pannello Gdpr](assets/gdpr-profile.webp)

*Figura: il proprio account — schermata reale del 28 dicembre 2026 (`/gdpr/admin/profile`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

Cambia nome, email e, se vuoi, la password; poi premi **Salva modifiche**.

## Impostazioni

Rotta: `/gdpr/admin/setting`. Solo per il **super-admin**: chi ha il ruolo
`gdpr::admin` non vede questa voce.

![Impostazioni del banner dei cookie](assets/gdpr-setting.webp)

*Figura: impostazioni del modulo — schermata reale del 28 dicembre 2026 (`/gdpr/admin/setting`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

- **Validità della scelta sui cookie**: dopo quanti giorni il banner torna a chiedere; il minimo è 180.
- **Barra informativa sui cookie tecnici**: se mostrarla quando il sito usa solo cookie tecnici.
- **Pagina della cookie policy**: il percorso senza la lingua.

Conferma con **Salva**. Il salvataggio non è stato provato per questo manuale.

## Nel sito pubblico

Questa parte è ricavata dal codice: non è stata provata per questo manuale.

### Banner cookie (front office)

1. Il middleware `InjectCookieBanner` inietta il banner nelle pagine pubbliche.
2. L'ospite sceglie accetta/rifiuta o apre le preferenze; la scelta è persistita
   nel cookie `__cookie_consent` e le categorie non necessarie restano disattive
   fino al consenso.

### Registrazione con consensi

1. Il widget `RegisterWidget` raccoglie i consensi durante la registrazione.
2. `SaveRegistrationConsentsAction` / `CollectGdprConsentsAction` persistono le
   scelte e `ValidateGdprConsentAction` verifica i dati prima del salvataggio.

### Esportazione dei propri dati

`POST /{lang}/account/export` (`ExportPersonalDataAction`): richiede sessione
con secondo fattore già superato e password attuale, risponde in JSON
`no-store`, con limite di 5 richieste al minuto. Non è provata per questo
manuale.

### Cancellazione account (diritto alla cancellazione)

1. L'utente autenticato apre `/{lang}/profile/edit` e usa il modulo
   "elimina account" (partial `delete-user-form` del tema).
2. La conferma invia `POST /{lang}/account/delete` con `confirm=cancella`
   e la password corrente (`current_password`): da una sessione lasciata
   aperta non si può chiudere l'account di un altro. La route richiede
   inoltre il secondo fattore già superato (middleware
   `EnsureMultiFactorChallengePassedMiddleware`).
3. `DeleteAccountAction` autorizza `deleteOwnAccount`, revoca i consensi
   (`RevokeGdprConsentsAction`), esegue la cancellazione lato User
   (`RevokeUserAccessAction`) e registra l'audit trail nel connection `user`.
   La GET sulla stessa route reindirizza alla home localizzata: non esiste una
   pagina di conferma dedicata.

## Se qualcosa non va

Ricavato dal codice, come la sezione qui sopra.

- **Il banner dei cookie ricompare a ogni visita**: il browser cancella i cookie o è una finestra privata, quindi la scelta
  non resta salvata.
- **Ho accettato tutto per sbaglio**: riapri le preferenze, oppure cancella i cookie del sito; alla visita dopo il banner
  chiede di nuovo.
- **La cancellazione dell'account si ferma**: manca il secondo fattore, la password attuale è sbagliata o non hai scritto
  `cancella`. La cancellazione è definitiva: non farla per prova.
- **Vedi i consensi di un'altra persona**: fermati e avvisa subito l'amministratore, senza modificare nulla.
- **Ho revocato un consenso ma lo vedo ancora nel registro**: la revoca vale da quel momento; la storia resta per poterla
  dimostrare.

## Tastiera, zoom e telefono

Il pannello deve potersi usare anche solo con **Tab** e **Invio** e con lo zoom del browser (Ctrl e +). Se un
pulsante non si raggiunge o non si legge, segnala pagina e passo: è un difetto da correggere, non un tuo errore.

## Link a codice/docs

- [ADR cancellazione account](../adr/0001-account-deletion-deactivates-and-keeps-proof.md)
- [ADR banner cookie](../adr/0003-cookie-banner-wired-by-the-module.md)
- [ADR prova dei consensi](../adr/0002-consent-proof-is-append-only.md)
- [Panoramica modulo](../README.md)
- [Azioni](../wiki/reference/raccolta-architettura.md#actions-b8f50ab98d)
- [DeleteAccountAction](../../app/Actions/Account/DeleteAccountAction.php)
- [RevokeGdprConsentsAction](../../app/Actions/Consent/RevokeGdprConsentsAction.php)
- [InjectCookieBanner](../../app/Http/Middleware/InjectCookieBanner.php)
- [Rotte web](../../routes/web.php)
- [Resource Consensi](../../app/Filament/Resources/ConsentResource.php)
- [Resource Finalità](../../app/Filament/Resources/TreatmentResource.php)

## Riferimenti semantici per gli agenti AI (@see)

@see laravel/Modules/Gdpr/app/Actions/Account/DeleteAccountAction.php
@see laravel/Modules/Gdpr/app/Actions/Consent/RevokeGdprConsentsAction.php
@see laravel/Modules/Gdpr/app/Http/Middleware/InjectCookieBanner.php
@see laravel/Modules/Gdpr/app/Filament/Resources/ConsentResource.php
@see laravel/Modules/Gdpr/app/Filament/Resources/TreatmentResource.php
@see laravel/Modules/Gdpr/routes/web.php
@see laravel/Modules/Gdpr/docs/adr/0001-account-deletion-deactivates-and-keeps-proof.md
@see laravel/Modules/Gdpr/docs/adr/0002-consent-proof-is-append-only.md
@see laravel/Modules/Gdpr/docs/adr/0003-cookie-banner-wired-by-the-module.md
@see laravel/Modules/Gdpr/docs/manuals/screenshots.json
