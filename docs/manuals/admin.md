# Manuale amministratore — modulo Gdpr

Scopo: dimostrare in ogni momento chi ha consentito a cosa e quando.
Accedi al pannello `gdpr/admin` con un account abilitato (ruolo
`gdpr::admin` o permessi assegnati).

![Dashboard del pannello Gdpr](assets/gdpr-dashboard.webp)

*Figura: dashboard del pannello Gdpr — schermata reale del 28 dicembre 2026 (`/gdpr/admin`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

## Operazioni

1. **Consensi** (`/gdpr/admin/consents`): elenco e dettaglio dei
   consensi raccolti; verifica utente, finalità e data.
2. **Registro trattamenti** (`/gdpr/admin/treatments`): dichiara una
   finalità prima di raccogliere consensi su di essa.
3. **Profili privacy** (`/gdpr/admin/profiles`): profili privacy degli utenti.
4. **Eventi privacy** (`/gdpr/admin/events`): registro storico degli eventi di
   consenso, la prova da conservare.

Le **Impostazioni** (`/gdpr/admin/setting`) non sono dell'amministratore del
modulo: le apre solo il `super-admin` (`SuperAdminOnlyTrait` sulla
`BaseSettingPage`); vedi [superadmin.md](superadmin.md).

![Elenco dei consensi nel pannello Gdpr](assets/gdpr-consents-list.webp)

*Figura: elenco dei consensi nel pannello Gdpr — schermata reale del 28 dicembre 2026 (`/gdpr/admin/consents`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

![Registro dei trattamenti](assets/gdpr-treatments-list.webp)

*Figura: registro dei trattamenti — schermata reale del 28 dicembre 2026 (`/gdpr/admin/treatments`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

![Registro degli eventi privacy](assets/gdpr-events-list.webp)

*Figura: registro degli eventi privacy — schermata reale del 28 dicembre 2026 (`/gdpr/admin/events`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

![Modulo di creazione di un trattamento](assets/gdpr-treatments-create.webp)

*Figura: modulo di creazione di un trattamento — schermata reale del 28 dicembre 2026 (`/gdpr/admin/treatments/create`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

![Elenco dei profili privacy](assets/gdpr-profiles-list.webp)

*Figura: Profili privacy — screenshot reale del 28 dicembre 2026 (`/gdpr/admin/profiles`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

## Limiti

- La cancellazione di un account non è un'operazione da pannello:
  avviene dal percorso utente, con password corrente e secondo
  fattore, e conserva la prova (cancellazione logica, non fisica).
- La prova storica degli eventi non va riscritta: ogni revoca si
  registra come nuovo evento.
- Dopo una nuova finalità, aggiorna i testi del banner cookie prima
  di raccogliere consensi su di essa.
