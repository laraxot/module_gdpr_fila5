<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Gdpr\Actions\Account\DeleteAccountAction;
use Modules\Gdpr\Actions\Account\ExportPersonalDataAction;
use Modules\Xot\Http\Middleware\EnsureMultiFactorChallengePassedMiddleware;

// Deregistrazione (DCP-164): GET per la vista, POST per l'azione.
// Non cancella fisicamente: Soft Deletes + revoca consensi + audit trail.
// Route caricata da XotBaseRouteServiceProvider (namespace Modules\Gdpr).
Route::match(['get', 'post'], '/{lang}/account/delete', [DeleteAccountAction::class, '__invoke'])
    ->where('lang', '[a-z]{2}')
    ->middleware(['auth', EnsureMultiFactorChallengePassedMiddleware::class])
    ->name('account.delete');

// Export dei propri dati (art. 15/20 GDPR, story 6217): solo POST con password
// attuale, risposta JSON no-store. Stessa guardia MFA della cancellazione.
Route::post('/{lang}/account/export', [ExportPersonalDataAction::class, '__invoke'])
    ->where('lang', '[a-z]{2}')
    ->middleware(['auth', EnsureMultiFactorChallengePassedMiddleware::class, 'throttle:5,1'])
    ->name('account.export');
