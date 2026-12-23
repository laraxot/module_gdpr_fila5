<?php

declare(strict_types=1);

namespace Modules\Gdpr\Tests\Feature\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Modules\Gdpr\Filament\Widgets\Auth\RegisterWidget;
use Modules\Gdpr\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

beforeEach(function (): void {
    /* @var \Modules\Gdpr\Tests\TestCase $this */
    LaravelLocalization::setLocale('en');
    app()->setLocale('en');
    config(['app.locale' => 'en']);
});

it('can render the registration page in English', function (): void {
    // Il titolo dipende dal tema del progetto: qui si controlla solo che la pagina e il widget si aprano
    gdprGet('/en/auth/register')->assertStatus(200);

    Livewire::test(RegisterWidget::class)->assertStatus(200);
});

it('displays the registration form elements in English', function (): void {
    gdprSkipUnlessPageShows('/en/auth/register', __('gdpr::register.title'));
    gdprGet('/en/auth/register')
        ->assertSeeTextInOrder([
            __('gdpr::register.fields.email.label'),
            __('gdpr::register.fields.password.label'),
            __('gdpr::register.fields.password_confirmation.label'),
            __('gdpr::register.fields.terms.label'),
        ]);
});

it('can register a new user', function (): void {
    RateLimiter::clear('register|127.0.0.1');
    $email = 'register-widget-'.uniqid().'@example.com';
    $password = 'Str0ng!Passw0rd#'.random_int(10, 99);

    $component = Livewire::test(RegisterWidget::class)
        ->set('first_name', 'Mario')
        ->set('last_name', 'Rossi')
        ->set('email', $email)
        ->set('password', $password)
        ->set('password_confirmation', $password)
        ->set('privacy_accepted', true)
        ->set('terms_accepted', true)
        ->call('submit');
    // le asserzioni dei trait Livewire non dichiarano il tipo di ritorno: chiamate separate, non concatenate
    $component->assertHasNoErrors();
    $component->assertRedirect();

    gdprTest()->assertDatabaseHasRow('users', ['email' => $email], 'user');
    Assert::assertTrue(Auth::check(), "Dopo la registrazione l'utente deve essere collegato.");
});

it('shows validation errors for invalid data', function (): void {
    RateLimiter::clear('register|127.0.0.1');

    Livewire::test(RegisterWidget::class)
        ->set('first_name', '')
        ->set('email', 'invalid-email')
        ->set('password', 'short')
        ->set('password_confirmation', 'mismatch')
        ->set('privacy_accepted', false)
        ->set('terms_accepted', false)
        ->call('submit')
        ->assertHasErrors([
            'first_name',
            'email',
            'password',
            'password_confirmation',
            'privacy_accepted',
            'terms_accepted',
        ]);
});

it('does not display duplicated phrases on the registration page', function (): void {
    $response = gdprGet('/en/auth/register');

    $response->assertDontSeeText('Informazioni Generali', false);
    $response->assertDontSeeText('Hai gia un account?', false);
});

it('uses correct English translations for benefits section', function (): void {
    gdprSkipUnlessPageShows('/en/auth/register', __('gdpr::register.title'));
    gdprGet('/en/auth/register')
        ->assertSeeTextInOrder([
            __('gdpr::register.benefits.community.title'),
            __('gdpr::register.benefits.community.cta'),
            __('gdpr::register.benefits.tutorials.title'),
            __('gdpr::register.benefits.tutorials.cta'),
            __('gdpr::register.benefits.networking.title'),
            __('gdpr::register.benefits.networking.cta'),
        ]);
});
