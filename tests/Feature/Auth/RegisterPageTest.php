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
<<<<<<< .merge_file_NDqk7c
    // Il titolo dipende dal tema del progetto: qui si controlla solo che la pagina e il widget si aprano
    gdprGet('/en/auth/register')->assertStatus(200);
=======
    gdprGet('/en/auth/register')
        ->assertStatus(200)
        // Il titolo della pagina e' del tema ospite: del modulo e' il form, quindi si cerca la sua prima etichetta.
        ->assertSeeText(__('gdpr::register.fields.first_name.label'));
>>>>>>> .merge_file_Miu5A3

    Livewire::test(RegisterWidget::class)->assertStatus(200);
});

it('displays the registration form elements in English', function (): void {
    gdprSkipUnlessPageShows('/en/auth/register', __('gdpr::register.title'));
    gdprGet('/en/auth/register')
        ->assertSeeInOrder([
            __('gdpr::register.fields.first_name.label'),
            __('gdpr::register.fields.last_name.label'),
            __('gdpr::register.fields.email.label'),
            __('gdpr::register.fields.password.label'),
            __('gdpr::register.fields.password_confirmation.label'),
        ]);
});

it('can register a new user', function (): void {
<<<<<<< .merge_file_NDqk7c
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
=======
    $email = 'auth-register-'.uniqid().'@example.test';

    Livewire::test(RegisterWidget::class)
        ->set('first_name', 'Test')
        ->set('last_name', 'User')
        ->set('email', $email)
        ->set('password', 'Str0ng-Passw0rd!2026')
        ->set('password_confirmation', 'Str0ng-Passw0rd!2026')
        ->set('privacy_accepted', true)
        ->set('terms_accepted', true)
        ->call('submit')
        ->assertHasNoErrors();

    // `users` sta sulla connessione `user`, non su quella di default.
    gdprTest()->assertDatabaseHasRow('users', [
        'email' => $email,
    ], 'user');
>>>>>>> .merge_file_Miu5A3
});

it('shows validation errors for invalid data', function (): void {
    RateLimiter::clear('register|127.0.0.1');

    Livewire::test(RegisterWidget::class)
<<<<<<< .merge_file_NDqk7c
        ->set('first_name', '')
=======
>>>>>>> .merge_file_Miu5A3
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

<<<<<<< .merge_file_NDqk7c
it('uses correct English translations for benefits section', function (): void {
    gdprSkipUnlessPageShows('/en/auth/register', __('gdpr::register.title'));
=======
it('shows the consents in English in the order privacy, terms, marketing', function (): void {
>>>>>>> .merge_file_Miu5A3
    gdprGet('/en/auth/register')
        ->assertSeeTextInOrder([
            __('gdpr::register.consents.privacy_policy_label'),
            __('gdpr::register.consents.terms_label'),
            __('gdpr::register.consents.marketing_label'),
        ]);
});
