<?php

declare(strict_types=1);

/*
<<<<<<< .merge_file_JVeYdm
 * Bootstrap Pest — modulo Gdpr.
 *
 * Questo file NON viene caricato: Pest legge `Pest.php` solo dalla cartella `tests/` della root. Per questo il
 * `pest()->extend(...)->in(...)` che c'era qui non legava nessun test al TestCase e 36 file su 38 giravano senza
 * applicazione Laravel ("A facade root has not been set"), vedi issue #244.
 *
 * Regole:
 * - ogni file di test dichiara `uses(\Modules\Gdpr\Tests\TestCase::class);` (come User e Predict);
 * - gli helper (`gdprGet()`, `gdprSkipUnlessPageShows()`, ...) stanno in `PestHelpers.php`, caricato da composer
 *   (`autoload-dev.files` di `Modules/Gdpr/composer.json`);
 * - niente `pest()->extend()`/`uses()->in()` qui: sarebbe codice morto.
 */
=======
 * Helper dei test del modulo Gdpr (gdprGet(), gdprPost(), createGdprConsent(), ...).
 * Ogni file che usa Laravel dichiara uses(\Modules\Gdpr\Tests\TestCase::class).
 */
require_once __DIR__.'/PestHelpers.php';
require_once __DIR__.'/PestStubs.php';
>>>>>>> .merge_file_nevs0q
