<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Modules\Gdpr\Actions\Account\ExportPersonalDataAction;
use Modules\Gdpr\Models\Consent;
use Modules\Gdpr\Tests\TestCase;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\Role;
use Symfony\Component\HttpKernel\Exception\HttpException;

use function Safe\file_get_contents;

uses(TestCase::class);

/*
 * Export interessato art. 15/20 (story 6217): la rotta esiste, e' solo POST
 * autenticata con MFA, e l'allowlist dell'azione non lascia uscire segreti.
 * Il giro completo con utente reale e password e' collaudo su DB usa-e-getta.
 */

test('la rotta di export esiste ed e solo POST', function (): void {
    $route = Route::getRoutes()->getByName('account.export');
    if ($route === null) {
        throw new RuntimeException('rotta account.export assente');
    }

    expect($route->methods())->toContain('POST')
        ->and($route->methods())->not->toContain('GET');
});

test('allowlist export senza segreti', function (): void {
    $source = file_get_contents(dirname(__DIR__, 2).'/app/Actions/Account/ExportPersonalDataAction.php');

    foreach (['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'] as $secret) {
        // I nomi possono comparire solo nel commento che li esclude, mai in allowlist.
        expect(substr_count($source, "'".$secret."'"))->toBe(0);
    }
    expect($source)->toContain('no-store')
        ->toContain('ConfirmCurrentPasswordAction');
});

test('execute esporta solo i dati propri, ruoli e consensi, senza segreti', function (): void {
    $user = UserFactory::new()->createOne([
        'email_verified_at' => now(),
    ]);
    $user->assignRole(Role::findOrCreate('gdpr-export-reader', 'web'));

    $altro = UserFactory::new()->createOne();

    Consent::factory()->createOne([
        'user_id' => $user->id,
        'user_type' => $user->getMorphClass(),
        'subject_id' => $user->id,
        'type' => 'privacy_policy',
        'accepted_at' => now()->subDay(),
        'revoked_at' => null,
    ]);
    Consent::factory()->createOne([
        'user_id' => $user->id,
        'user_type' => $user->getMorphClass(),
        'subject_id' => $user->id,
        'type' => 'marketing',
        'accepted_at' => now()->subDays(2),
        'revoked_at' => now()->subHour(),
    ]);
    // Consenso di un altro utente: non deve uscire nell'export.
    Consent::factory()->createOne([
        'user_id' => $altro->id,
        'user_type' => $altro->getMorphClass(),
        'subject_id' => $altro->id,
        'type' => 'privacy_policy',
        'accepted_at' => now(),
    ]);

    $payload = app(ExportPersonalDataAction::class)->execute($user);

    expect($payload['exported_at'])->not->toBeEmpty()
        ->and(array_keys($payload['account']))->toBe([
            'id', 'name', 'first_name', 'last_name', 'email', 'lang', 'type', 'state',
            'is_active', 'email_verified_at', 'created_at', 'updated_at',
        ])
        ->and($payload['account']['id'])->toBe($user->id)
        ->and($payload['account']['email'])->toBe($user->email)
        ->and($payload['roles'])->toContain('gdpr-export-reader')
        ->and($payload['consents'])->toHaveCount(2);

    $tipi = array_column($payload['consents'], 'type');
    sort($tipi);
    expect($tipi)->toBe(['marketing', 'privacy_policy']);

    $json = json_encode($payload, JSON_THROW_ON_ERROR);
    foreach (['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'] as $secret) {
        expect($json)->not->toContain('"'.$secret.'"');
    }
    expect($json)->not->toContain($altro->email);
});

test('invoke richiede autenticazione e password attuale, risponde no-store', function (): void {
    $action = app(ExportPersonalDataAction::class);

    // Senza sessione: 401, nessun dato.
    try {
        $action(Request::create('/it/account/export', 'POST', ['current_password' => 'password123']));
        throw new RuntimeException('atteso abort 401 senza autenticazione');
    } catch (HttpException $e) {
        expect($e->getStatusCode())->toBe(401);
    }

    $user = UserFactory::new()->createOne();
    $this->actingAs($user);

    // Password sbagliata: errore di validazione, nessun export.
    try {
        $action(Request::create('/it/account/export', 'POST', ['current_password' => 'sbagliata']));
        throw new RuntimeException('attesa ValidationException con password sbagliata');
    } catch (ValidationException $e) {
        expect($e->errors())->toHaveKey('current_password');
    }

    $response = $action(Request::create('/it/account/export', 'POST', ['current_password' => 'password123']));

    expect($response->getStatusCode())->toBe(200)
        ->and($response->headers->get('Cache-Control'))->toContain('no-store')
        ->and($response->headers->get('Content-Disposition'))->toContain('dati-personali.json');

    $data = json_decode((string) $response->getContent(), true, 512, JSON_THROW_ON_ERROR);
    if (! is_array($data) || ! is_array($data['account'] ?? null)) {
        throw new RuntimeException('export JSON senza account');
    }
    expect($data['account']['email'] ?? null)->toBe($user->email)
        ->and($data)->toHaveKeys(['exported_at', 'account', 'roles', 'consents']);
});
