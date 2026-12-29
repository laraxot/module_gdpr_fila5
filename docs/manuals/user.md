# Manuale utente — modulo Gdpr

Scopo: dare, negare e revocare i consensi e gestire i propri dati.
Non c'è una sezione autonoma da aprire: interagisci nel banner
cookie, nella registrazione e nella pagina profilo del sito.

## Operazioni

1. **Banner cookie**: accetta o rifiuta le categorie proposte. Le
   categorie non necessarie (analytics, marketing) restano spente
   finché non le accetti esplicitamente; la scelta viene registrata
   con la sua prova.
2. **Registrazione**: privacy e termini sono obbligatori, il
   marketing è facoltativo.
3. **Profilo privacy**: rivedi i consensi dati e revocali quando vuoi;
   la revoca vale da quel momento e viene registrata.
4. **Cancellazione account**: dal profilo, con conferma, password
   corrente e secondo fattore già superato. L'account viene
   disattivato subito (consensi revocati, accessi e token annullati);
   la prova richiesta dalla legge viene conservata in forma ridotta,
   non cancellata fisicamente.

![Pagina del proprio account nel pannello Gdpr](assets/gdpr-profile.webp)

*Figura: Il proprio account — screenshot reale del 28 dicembre 2026 (`/gdpr/admin/profile`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

## Cosa non puoi fare

- Vedere i consensi di altre persone.
- Modificare le finalità di trattamento o i testi legali.
- Entrare nel pannello `gdpr/admin` senza un ruolo abilitato.

## Errori frequenti

- **Cancellazione bloccata**: secondo fattore non completato o
  password corrente errata.
- **Consenso non salvato**: banner chiuso senza effettuare una scelta.
