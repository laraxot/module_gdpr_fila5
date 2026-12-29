# Manuale super admin — modulo Gdpr

Il ruolo `super-admin` (come `gdpr::admin`) supera le policy del
modulo e vede tutte le schermate del pannello `gdpr/admin`, le stesse
descritte nel [manuale amministratore](admin.md), più le **Impostazioni**
(`/gdpr/admin/setting`), riservate al solo super-admin
(`SuperAdminOnlyTrait`): `gdpr::admin` non le apre.

![Impostazioni del pannello Gdpr](assets/gdpr-setting.webp)

*Figura: impostazioni del pannello Gdpr — schermata reale del 28 dicembre 2026 (`/gdpr/admin/setting`), istanza di prova con
dati sintetici; manifesto `screenshots.json`.*

## Responsabilità

- Assegnare il ruolo `gdpr::admin` solo a chi deve gestire consensi e
  trattamenti, con account nominativi.
- Verificare che testi legali, recapiti del titolare e tempi di
  conservazione siano quelli del progetto ospitante: il modulo
  fornisce i meccanismi, non i contenuti legali.
- Controllare periodicamente eventi e profili per anomalie.

## Limiti

Il super admin non può aggirare il secondo fattore né la password
corrente nella cancellazione account, e non deve riscrivere la prova
dei consensi: le revoche si registrano, non si cancellano.
