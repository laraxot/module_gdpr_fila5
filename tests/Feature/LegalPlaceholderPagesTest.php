<?php

declare(strict_types=1);

use Modules\Gdpr\Tests\TestCase;

uses(TestCase::class);

/*
 * D1/D7 (Marco 2026-12-25): privacy e terms esistono come segnaposto dichiarati,
 * senza testi legali inventati; la registrazione resta sospesa in coerenza.
 */
test('privacy and terms answer with a declared placeholder, not invented legal text', function (string $slug): void {
    app()->setLocale('it');

    $this->withoutVite()->get('/it/'.$slug)
        ->assertOk()
        ->assertSee(e(__('gdpr::legal_pages.'.$slug.'.title')), false)
        ->assertSee(e(__('gdpr::legal_pages.'.$slug.'.placeholder')), false)
        ->assertSee(e(__('gdpr::legal_pages.registration_suspended')), false)
        ->assertDontSee('gdpr::legal_pages.', false);
})->with(['privacy', 'terms']);

test('public registration stays suspended while legal texts are placeholders', function (): void {
    // Su Quaeris il default e' false (config/auth.php); qui si prova il gate.
    config(['auth.registration_enabled' => false]);

    $this->withoutVite()->get('/it/auth/register')->assertNotFound();
});
