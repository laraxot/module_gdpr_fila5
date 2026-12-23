<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Gdpr\Actions\Account\DeleteAccountAction;
use Modules\Xot\Http\Middleware\EnsureMultiFactorChallengePassedMiddleware;

// Deregistrazione (DCP-164): GET per la vista, POST per l'azione.
// Non cancella fisicamente: Soft Deletes + revoca consensi + audit trail.
// Route caricata da XotBaseRouteServiceProvider (namespace Modules\Gdpr).
// Sotto MFA come le altre rotte fuori pannello (laraxot/module_quaeris_fila5#84): e' un'azione
// distruttiva (soft-delete account + revoca token), una sessione con la sola password o solo
// SSO non deve poterla eseguire saltando il secondo fattore obbligatorio.
Route::match(['get', 'post'], '/{lang}/account/delete', [DeleteAccountAction::class, '__invoke'])
    ->where('lang', '[a-z]{2}')
<<<<<<< .merge_file_rVS0DJ
    ->middleware('auth')
=======
    ->middleware(['auth', EnsureMultiFactorChallengePassedMiddleware::class])
>>>>>>> .merge_file_gh9JTZ
    ->name('account.delete');
