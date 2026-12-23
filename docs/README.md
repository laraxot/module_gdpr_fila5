# Modulo Gdpr - Documentazione

## Panoramica

Il modulo Gdpr gestisce il sistema completo di compliance GDPR per l'applicazione Laraxot PTVX. Implementa la gestione dei consensi, dei trattamenti dati e degli eventi di privacy in conformità con il Regolamento Generale sulla Protezione dei Dati (GDPR).

## Business Logic

### Sistema di Consensi
Il modulo implementa un sistema completo per la gestione dei consensi:

#### 1. Trattamenti (Treatments)
- **Definizione Trattamenti**: Configurazione dei diversi tipi di trattamento dati
- **Documentazione**: Versioni documenti e URL per informativa privacy
- **Ponderazione**: Sistema di pesi per priorità dei trattamenti
- **Stati**: Attivo/Inattivo e Obbligatorio/Opzionale

#### 2. Consensi (Consents)
- **Tracciamento Consensi**: Registrazione esplicita dei consensi per trattamento
- **Soggetti**: Collegamento a utenti o profili anonimi
- **Audit Trail**: Tracciamento completo data/ora e operatore
- **UUID Based**: Sistema UUID per identificazione univoca

#### 3. Eventi Privacy (Events)
- **Eventi di Privacy**: Registrazione di tutti gli eventi privacy rilevanti
- **Categorizzazione**: Diversi tipi di eventi (accesso, modifica, cancellazione)
- **Contesto**: Dettagli completi su cosa, quando, chi

#### 4. Profili (Profiles)
- **Gestione Profili**: Dati anagrafici per soggetti non utenti del sistema
- **Privacy by Design**: Architettura orientata alla privacy

## Componenti Principali

### Modelli Core
- **Treatment**: Definizione e configurazione dei trattamenti dati
- **Consent**: Registrazione consensi specifici per trattamento
- **Event**: Eventi di privacy e audit trail
- **Profile**: Gestione profili per privacy

### Filament Resources
Il modulo espone 4 risorse Filament per la gestione completa:

- **TreatmentResource**: Gestione definizioni trattamenti
- **ConsentResource**: Registrazione e gestione consensi
- **EventResource**: Visualizzazione eventi privacy
- **ProfileResource**: Gestione profili privacy

### Base Architecture
- **BaseModel**: Estensione Model con trait Xot (Updater)
- **BasePivot/BaseMorphPivot**: Relazioni pivot per consensi
- **UUID System**: Identificazione univoca per tutti i record
- **Soft Deletes**: Cancellazione logica per audit trail

## Architettura Tecnica

### Pattern Implementati
- **Repository Pattern**: Per gestione dati strutturata
- **Policy Pattern**: Per controllo accessi granulare
- **Observer Pattern**: Per audit automatico eventi
- **Factory Pattern**: Per generazione dati di test

### Integrazione con Altri Moduli
- **User**: Collegamento a utenti del sistema
- **Activity**: Tracciamento completo modifiche
- **Lang**: Sistema traduzioni completo
- **Xot**: Estensione classi base

### Database Architecture
- **Connessione Dedicata**: Usa connessione `user` per dati sensibili
- **UUID Primary Keys**: Identificazione univoca senza sequenzialità
- **Audit Fields**: Tracciamento created_by, updated_by, deleted_by
- **Soft Deletes**: Cancellazione logica per compliance

## Configurazione

### File di Configurazione
- `config/gdpr.php`: Configurazioni principali
- Variabili ambiente per parametri privacy

### Traduzioni
Struttura completa in:
- `lang/it/`: Italiano (principale)
- `lang/en/`: Inglese
- `lang/de/`: Tedesco

Supporto completo per:
- Label e placeholder per tutti i campi
- Messaggi di validazione privacy
- Azioni e operazioni GDPR
- Notifiche e feedback compliance

## Funzionalità Avanzate

### Compliance GDPR
- **Consenso Esplicito**: Registrazione consensi per ogni trattamento
- **Diritto all'Oblio**: Cancellazione dati con audit trail
- **Portabilità Dati**: Export dati in formato strutturato
- **Limitazione Trattamento**: Gestione limitazioni specifiche

### Audit Trail
- **Eventi Automatici**: Registrazione automatica di tutti gli eventi
- **Contesto Completo**: Dettagli su operazioni effettuate
- **Storico Immutabile**: Tracciamento modifiche nel tempo
- **Report Compliance**: Generazione report per verifiche

### Gestione Documenti
- **Versionamento**: Controllo versioni documenti privacy
- **URL Esterne**: Collegamento a documenti informativa
- **Validazione**: Verifica validità documenti
- **Archiviazione**: Storage sicuro documenti

## Testing

### Test Coverage
- Unit test per logica privacy
- Feature test per flussi GDPR
- Test policy e autorizzazioni
- Test audit trail e eventi

### Comandi Test
```bash
php artisan test --filter=Gdpr
php artisan test --filter=ConsentTest
php artisan test --filter=TreatmentTest
php artisan test --filter=PrivacyTest
```

## Collegamenti

### Documentazione Interna
- [Privacy Policy Implementation](./privacy-policy.md)
- [GDPR Compliance Guide](./gdpr-compliance.md)
- [Audit Trail System](./audit-trail.md)
- [Consent Management](./consent-management.md)

### Documentazione Moduli Correlati
- [Modulo Xot Service Provider Architecture](../xot/docs/service-provider-architecture.md)
- [Modulo User Authentication System](../user/docs/README.md)
- [Modulo Activity Audit Trail](../activity/docs/README.md)
- [Modulo Lang Translation System](../lang/docs/README.md)

### Documentazione Esterna
- [GDPR Official Website](https://gdpr.eu/)
- [Laravel Privacy Package](https://github.com/spatie/laravel-permission)
- [Filament GDPR Resources](https://filamentphp.com/plugins/filament-gdpr)

*Ultimo aggiornamento: Sistema di documentazione automatica*
---
<<<<<<< .merge_file_ux1YwO
=======
qmd: "README"
issues: ["https://github.com/laraxot/base_techplanner_fila5/issues/64"]
discussions: []
>>>>>>> .merge_file_CbNh53
title: "Gdpr Module Documentation"
type: documentation
tags: [module, documentation, index]
created: 2026-06-05
<<<<<<< .merge_file_ux1YwO
updated: 2026-06-05
=======
updated: 2026-11-19
module: Gdpr
>>>>>>> .merge_file_CbNh53
---

# Modulo Gdpr

<<<<<<< .merge_file_ux1YwO
## Overview

Il modulo **Gdpr** fa parte dell'ecosistema Laraxot PTVX.

## Scopo

Gestisce le funzionalità specifiche del dominio Gdpr.

## Struttura

```
Gdpr/
├── app/
│   ├── Models/
│   ├── Filament/
│   └── ...
├── docs/
├── lang/
└── resources/
```

## Dipendenze

- [Xot Base](../Xot/docs/)
- [User Module](../User/docs/)

## Collegamenti

- [Documentazione Root](../../../docs/GDPR_MODULE.md)

## Backlinks

- [Moduli correlati](../README.md)
=======
Punto di ingresso della documentazione del modulo. L'elenco completo, file per file,
è in [index.md](./index.md); qui ci sono solo le aree principali.
Prova dei consensi, cookie banner, registrazione con consensi e cancellazione dell'account (GDPR artt. 7, 17 e 13-14) per i
progetti Laraxot. Pacchetto Composer `laraxot/module_gdpr_fila5`, namespace `Modules\Gdpr`, provider `GdprServiceProvider` e
`Providers\Filament\AdminPanelProvider` (pannello `gdpr::admin`).

Il modulo e' condiviso tra progetti: possiede i **meccanismi** (tabelle, Action, banner, form di registrazione), non i testi
legali, i recapiti del titolare o le scelte di conservazione, che sono del progetto ospite (config del tenant, traduzioni, tema).

## Cosa fa oggi (verificato sul codice)

Il modulo **Gdpr** gestisce la conformità privacy dell'ecosistema Laraxot:

- **Consensi** (`Models/Consent`, `Models/Treatment`, `Models/Event`): trattamenti, consensi
  dati/revocati, storico eventi; salvataggio tramite `Actions/SaveGdprConsentsAction` e
  `Actions/UpdateGdprConsentsAction` (listener `Listeners/SaveGdprConsents` sulla registrazione).
- **Cookie** (`Actions/Cookie`, `Datas/CookieData`, `Datas/CookieInventoryData`,
  `Enums/CookieCategory`): inventario cookie, banner e guardia sui cookie impostati.
- **Account** (`Actions/Account`): cancellazione account ed esportazione dati dell'interessato.
- **Pannello Filament** (`Filament/`): risorse per trattamenti, consensi ed eventi.

## Mappa della documentazione

| Area | Dove |
|------|------|
| Indice completo dei file | [index.md](./index.md) |
| Panoramica e business logic | [gdpr-module-overview.md](./gdpr-module-overview.md), [business-logic-overview.md](./business-logic-overview.md) |
| Architettura | [architecture.md](./architecture.md), [architecture-rules.md](./architecture-rules.md), [architecture/](./architecture/) |
| Consensi e cookie | [consents.md](./consents.md), [cookie-consent.md](./cookie-consent.md), [consent/](./consent/), [_integration/](./_integration/) |
| Pacchetti integrati | [packages/](./packages/) |
| Generazione PDF | [html2pdf/README.md](./html2pdf/README.md), [gdpr-pdf-reports.md](./gdpr-pdf-reports.md) |
| Modelli e migrazioni | [data-models.md](./data-models.md), [models/](./models/), [migrations.md](./migrations.md) |
| Test | [testing.md](./testing.md), [testing/](./testing/) |
| Qualità (PHPStan, DRY/KISS) | [phpstan-fixes.md](./phpstan-fixes.md), [analysis/](./analysis/), [code-quality-report.md](./code-quality-report.md) |
| Roadmap | [roadmap/README.md](./roadmap/README.md), [development/](./development/) |
| Story BMAD | [stories/](./stories/), [bmad/README.md](./bmad/README.md) — audit corrente: [stories/0020-audit-qualita.story.md](./stories/0020-audit-qualita.story.md) |
| Task | [tasks/](./tasks/) |
| Wiki / second brain | [wiki/README.md](./wiki/README.md), [llm-wiki/](./llm-wiki/) |
| Materiale importato (non canonico) | [raw/README.md](./raw/README.md), [root-md-files/](./root-md-files/) |

## Guide operative

- [Getting Started](./getting-started.md) — installazione e configurazione
- [Contributing](./contributing.md) — workflow di sviluppo e checklist
- [On-Demand Pattern](./ON-DEMAND-PATTERN.md) — caricamento efficiente della documentazione
- [QMD Setup](./QMD-SETUP.md) — ricerca locale
- [Performance](./PERFORMANCE-OPTIMIZATION.md) — metriche e best practice
- [Project Structure](./PROJECT-STRUCTURE.md) — layout delle cartelle
- [AI Methodologies](./ai-methodologies.md)
- Link di ricerca: [cloudflare](./cloudflare.md), [filament](./filament.md), [google-analytics](./google-analytics.md), [links](./links.md), [repo](./repo.md)

## Dipendenze

- [Xot](../../Xot/docs/README.md) — classi base XotBase
- [User](../../User/docs/README.md) — soggetti dei consensi
- [Activity](../../Activity/docs/README.md) — log attività

## Convenzioni dei nomi

Niente date nei nomi di file e cartelle (la data va nel frontmatter `created:`),
kebab-case minuscolo. Vedi [file-naming-rules.md](./file-naming-rules.md).
| Funzione | Dove | Pagina |
|---|---|---|
| Prova dei consensi: una riga `consents` per scelta, revoca con `revoked_at` | `Actions/SaveGdprConsentsAction`, `Actions/Consent/*`, trait `HasGdpr` | [consents.md](consents.md) |
| Registrazione con tre consensi (privacy, termini, marketing) | `Filament/Widgets/Auth/RegisterWidget` | [registration.md](registration.md), [register-widget-copy-ownership.md](register-widget-copy-ownership.md) |
| Cancellazione dell'account (soft delete + revoca) | `Actions/Account/DeleteAccountAction`, rotta `account.delete` | [account-deletion.md](account-deletion.md) |
| Banner cookie e inventario dei cookie | `GdprServiceProvider`, `Http/Middleware/InjectCookieBanner`, `Actions/Cookie/GetCookieInventoryAction` | [cookie-banner.md](cookie-banner.md) |
| Back office di trattamenti, consensi, eventi, profili | `Filament/Resources/*`, `Filament/Pages/SettingPage` | [admin-panel.md](admin-panel.md) |

Non c'e' ancora: export dei dati dell'interessato, registro delle richieste, job di purga, DPIA, procedura di violazione
(vedi [data-subject-rights.md](data-subject-rights.md) e [roadmap.md](roadmap.md)).
>>>>>>> .merge_file_CbNh53

## Dipendenze

- Pacchetto: `statikbe/laravel-cookie-consent` (il modulo ne sostituisce traduzioni e vista del banner).
- Moduli: `Xot` (base: `XotBaseServiceProvider`, `XotBaseResource`, `XotBaseMigration`), `Tenant` (config per tenant),
  `User` (utente, `CreateUserAction`, token), `UI`. `Activity` e' opzionale (cancellazione dell'account).

<<<<<<< .merge_file_ux1YwO
- [On-Demand Pattern](./ON-DEMAND-PATTERN.md) — Pattern per caricamento efficiente
- [QMD Setup](./QMD-SETUP.md) — Configurazione ricerca locale
- [Performance](./PERFORMANCE-OPTIMIZATION.md) — Metriche e best practice
- [Project Structure](./PROJECT-STRUCTURE.md) — Directory layout
=======
## Dove leggere

- Mappa di tutti i documenti: [00-index.md](00-index.md).
- Perche' il codice e' fatto cosi': [adr/README.md](adr/README.md). Cosa promettono le Action: [contracts/README.md](contracts/README.md).
- Regole per chi tocca il modulo: [conventions.md](conventions.md). Debito noto: [code-quality.md](code-quality.md).
>>>>>>> .merge_file_CbNh53
