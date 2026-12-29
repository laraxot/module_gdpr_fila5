---
title: "Gdpr: pagine interne del pannello e factory dei modelli"
type: guide
updated: 2026-12-29
issue: laraxot/laravelpizza.com#620
---
# Pannello Gdpr: pagine interne (back office)

Solo il pannello `/gdpr/admin`; registrazione e consensi del front office sono altrove.

- `ConsentsTable`: trattamento, soggetto (copiabile), tipo, accettato il, revocato il (rosso), creato il; modifica dal
  selettore delle colonne. L'indirizzo IP non entra nelle liste (minimizzazione dei dati, resta nel record).
- `EventsTable`: azione (badge), trattamento, soggetto, creato il; consenso dal selettore.
- `ProfilesTable`: nome, cognome, email (prima solo id e date). Nel modulo condiviso la tabella ha già più colonne
  (tipo, nome completo, attivo, utente): il port non la tocca.
- Il cluster `Clusters/Profile` ripete Consensi e Profili privacy sugli stessi modelli: LaravelPizza lo nasconde con
  `xra.hidden_panel_components` (`'gdpr::admin' => ['Modules\Gdpr\Filament\Clusters\Profile*']`).
- Nomi delle risorse e delle colonne nei file di lingua (`model.*`, `fields.*`).

Default generali: `Modules/Xot/docs/back-office-internal-pages.md`.

<a id="factories-16dedc9034"></a>

## Gdpr: factory dei modelli

Test di guardia: `tests/Feature/Factories/ProfileFactoryTest.php` (il `TestCase` del modulo riporta indietro anche la
connessione `gdpr`).

### `Profile` (`profiles`)

- **Problema**: la factory aveva la definizione vuota. Con `profiles.id` stringa (UUID, come in questo progetto)
  l'insert partiva senza chiave: con MySQL non stretto nasceva una riga con id `''`, che rompeva l'elenco dei
  profili (link con chiave vuota); con MySQL stretto falliva con `Field 'id' doesn't have a default value`.
- **Causa**: `Modules\Gdpr\Models\Profile` estende `BaseProfile` (User), che legge il tipo della chiave dallo schema
  ma non genera l'UUID (lo fa il profilo del progetto con `HasUuids`).
- **Correzione (factory)**: se la chiave non e' auto-incrementale la factory da' un UUID; con `id` intero (altri
  progetti) lascia fare al database. Piu' nome, cognome, email e telefono.
- **Aperto**: anche creare un `Gdpr\Models\Profile` fuori dalla factory (es. dal pannello) non genera la chiave;
  la correzione giusta e' nel modello (`HasUuids` quando la chiave e' stringa), fuori dal perimetro di #623.
