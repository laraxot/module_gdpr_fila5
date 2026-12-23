# Gdpr — manuale admin

Scopo: dimostrare in ogni momento chi ha consentito a cosa e quando.

Accesso: pannello Filament `gdpr/admin` con account abilitato dalla
base ospitante.

Operazioni passo passo (risorse reali in `app/Filament/Resources`):
1. Dashboard: stato generale del modulo.
2. Consensi (ConsentResource): elenco, creazione e dettaglio dei
   consensi raccolti; verifica utente, finalità e data.
3. Trattamenti (TreatmentResource): finalità di trattamento
   dichiarate; creane una prima di raccogliere consensi su di essa.
4. Profili (ProfileResource): profili privacy degli utenti.
5. Eventi (EventResource): eventi di consenso, la prova storica.
6. Impostazioni (SettingPage) e EditProfile per il proprio profilo.

Cosa non puoi fare: cancellare fisicamente un account dal pannello
(il flusso è soft-delete dal percorso utente), modificare la prova
storica degli eventi senza lasciare traccia.

Errori frequenti: consenso senza trattamento collegato; testi del
banner non aggiornati dopo una nuova finalità (`lang/it/texts.php`,
`inject_cookie_banner.php`).

Screenshot reali: `assets/gdpr-dashboard.webp`,
`gdpr-consents-list.webp`, `gdpr-consents-create.webp`,
`gdpr-treatments-list.webp`, `gdpr-profiles-list.webp`,
`gdpr-events-list.webp`, `gdpr-setting.webp` (manifesto
`screenshots.json`). Da catturare: dettaglio singolo consenso con
prova (admin, consenso di esempio con utente sintetico).
