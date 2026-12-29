---
title: "Contratto — HandleRegistrationErrorAction"
type: contract
action: "Modules\\Gdpr\\Actions\\Registration\\HandleRegistrationErrorAction"
module: Gdpr
status: active
tags: [contract, action, gdpr, registrazione, log, privacy]
created: 2026-11-26
updated: 2026-12-28
---

# HandleRegistrationErrorAction

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Registration/HandleRegistrationErrorAction.php`.

Stato d'uso: oggi **nessun codice la chiama** (`rg HandleRegistrationErrorAction`: solo la classe e il suo test). Né
`RegisterWidget` né `GdprConsentForm` la usano. Il contratto fissa cosa promette se qualcuno la collega, e cosa non va esteso.

## Input

- `execute(\Exception $e, XotBaseWidget $widget)`: l'eccezione della registrazione fallita. `$widget` non è usato nel corpo.

## Output

- Nessuno (`void`). Non rilancia l'eccezione e non fa redirect.

## Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| GDPR-REGERR-INV-1 | L'errore è sempre scritto a livello `error` nel log prima di avvisare la persona. | — (non dimostrato) |
| GDPR-REGERR-INV-3 | Il log non contiene IP, user agent né il messaggio dell'eccezione. | `GDPR-REGERR-INV-3` |
| GDPR-REGERR-INV-2 | La persona vede solo i testi generici `gdpr::register.error` e `gdpr::register.error_message`: il messaggio dell'eccezione non va mai nella notifica. | — (non dimostrato) |

Test: `tests/Unit/Actions/HandleRegistrationErrorActionTest.php` prova INV-3 con una `QueryException` sintetica; INV-1 e INV-2
restano da dimostrare.

## Effetti collaterali

Nell'ordine:

1. `Log::error('Registration failed', ['exception_class', 'code', 'file', 'line', 'frames'])`.
2. `Filament\Notifications\Notification` di tipo `danger`, in sessione.

## Errori

- Nessuna eccezione propria. Se il log o la notifica falliscono, l'eccezione arriva al chiamante.

## Non fa

- Non fa rollback: la transazione della registrazione è del chiamante.
- Non distingue gli errori (utente duplicato, database giù, posta): messaggio unico.
- Non cancella né anonimizza i dati già salvati prima dell'errore.

Privacy (quaeris-tv/base_quaeris_fila5#1344, 2026-12-28): il log non contiene IP, user agent né il messaggio dell'eccezione. Per una
`QueryException` quel messaggio include l'SQL con i valori legati (email, nome). Per la diagnosi restano classe, codice, file, riga e
percorso delle chiamate senza argomenti (`getTraceAsString()` ne riporta i primi caratteri). Lo stesso vale per i log di `RegisterWidget` e del salvataggio dei
consensi: l'IP resta solo nel consenso salvato.
