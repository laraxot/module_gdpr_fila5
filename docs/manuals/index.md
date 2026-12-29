---
title: "Manuale Gdpr"
type: manuals-index
status: active
module: Gdpr
audience: utente, amministratore, super-admin, agente AI
created: 2026-12-26
updated: 2026-12-29
issues: [1337, 1290]
qmd: "manuale gdpr indice ingresso pannello ruoli menu problemi"
---

# Manuale Gdpr

Gdpr gestisce **consensi e privacy**: barra dei cookie, consensi in registrazione, registro dei trattamenti, cancellazione dell'account.

## In breve

- **Dove**: pannello `/gdpr/admin`, accesso da `/gdpr/admin/login`; sul sito, barra dei cookie, registrazione e profilo
- **Per chi**: cittadini, per i propri consensi; chi cura la privacy, nel pannello
- **Non fa**: non sostituisce le decisioni di titolare e DPO; la cancellazione dai backup è del modulo Quaeris

## Cosa vuoi fare?

| Voglio… | Vai a |
|---|---|
| Revocare un consenso | [Guida utente](user.md) |
| Cancellare il mio account | [Passo passo](manuale-utente.md#cancellazione-account-diritto-alla-cancellazione) |
| Esportare i miei dati | [Esportazione](manuale-utente.md#esportazione-dei-propri-dati) |
| Consultare consensi e trattamenti | [Guida amministratore](admin.md) |

## Chi può fare cosa

| Chi sei | Cosa puoi fare |
|---|---|
| Visitatore e utente | Gestisce i propri consensi: [guida](user.md) |
| Chi ha i permessi `consent.*`, `treatment.*`, `profile.*`, `event.*` | Le sole azioni corrispondenti al permesso |
| `gdpr::admin` | Entra nel pannello e supera le policy del modulo: [guida](admin.md) |
| `super-admin` | Come sopra, più le Impostazioni: [guida](superadmin.md) |

## Voci del pannello

| Voce del menu | A cosa serve | Codice |
|---|---|---|
| Consensi | Consensi raccolti | [ConsentResource](../../app/Filament/Resources/ConsentResource.php) |
| Registro trattamenti | Trattamenti e finalità | [TreatmentResource](../../app/Filament/Resources/TreatmentResource.php) |
| Eventi privacy | Eventi registrati | [EventResource](../../app/Filament/Resources/EventResource.php) |
| Profili privacy | Profili collegati alla privacy | [ProfileResource](../../app/Filament/Resources/ProfileResource.php) |
| Impostazioni | Durata del consenso, barra informativa, indirizzo dell'informativa. Solo super-admin | [SettingPage](../../app/Filament/Pages/SettingPage.php) |

## Se qualcosa non va

| Cosa vedi | Perché | Cosa fare |
|---|---|---|
| Non vedi una voce del pannello | Manca il permesso, oppure è una pagina del super-admin | Chiedi a chi gestisce i ruoli |
| Problemi con cookie, consensi o account | Dipende dal caso | [Soluzioni passo passo](manuale-utente.md#se-qualcosa-non-va) |

## Limiti e stato delle prove

- 9 schermate reali del 28 dicembre 2026, con dati sintetici, nel [manuale completo](manuale-utente.md). Provano che le pagine si aprono, non che salvataggi e invii riescano. Nessuna da telefono.
- Barra dei cookie, registrazione con consensi e cancellazione dell'account sono lette dal codice, non provate a video.
- Le schermate sono state fatte solo da super-admin: prova con gli altri ruoli e prova di accessibilità non ancora eseguite.
- Testi legali, nomine e collaudi sono atti esterni al codice.

## Dove guardare nel codice

Percorsi dalla radice del repository, utili anche agli agenti AI.

- `laravel/Modules/Gdpr/app/Models/Policies/GdprBasePolicy.php`: chi supera i permessi

## PDF derivato

`manuale-utente.pdf` in questa cartella e' rigenerato il 2026-12-28 da `manuale-utente.md` con `bin/build-manuals-pdf.py` (base dev e1438cf0d791, sha256 fonte: 0b657c338f70f0e09a2595d4081dfc01adafe82f7a71570f4565669ea1c3ccd4); la fonte canonica resta il Markdown.

## Pagine confluite qui

Il 2026-12-28 (#1337) i contenuti ancora validi di `README.md`, `user-manual.md` sono stati riuniti in questa pagina. I testi originali si leggono con
`git show 383b461ce3:<percorso del file>`.

Il 2026-12-29 (#1314) sono state tolte le pagine modello tornate con la sincronizzazione dei moduli (nessuna schermata, ruoli di altri progetti): elenco e testi in `docs/qualita/audits/documenti-consolidati-nelle-raccolte.csv`.

---

[Tutti i manuali](../../../../../docs/manuals/index.md) · [Regole dei file Markdown](../../../../../docs/agenti-e-operazioni/rules/convenzione-file-md-rule.md)
