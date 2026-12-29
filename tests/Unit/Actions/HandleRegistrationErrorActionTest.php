<?php

declare(strict_types=1);

namespace Modules\Gdpr\Tests\Unit\Actions;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Modules\Gdpr\Actions\Registration\HandleRegistrationErrorAction;
use Modules\Gdpr\Tests\TestCase;
use Modules\Xot\Filament\Widgets\XotBaseWidget;

use function Safe\json_encode;

uses(TestCase::class);

/*
 * #1344: il messaggio di una QueryException contiene l'SQL coi valori legati. Nel log non devono arrivare email, nome
 * ne' IP di chi si stava registrando.
 */
test('il log di una registrazione fallita non contiene i dati della persona', function (): void {
    $logged = [];
    Log::shouldReceive('error')->once()->andReturnUsing(static function (string $message, array $context) use (&$logged): void {
        $logged = ['message' => $message, 'context' => $context];
    });

    $fail = static function (string $email, string $name): never {
        throw new QueryException('mysql', 'insert into users (email, name) values (?, ?)', [$email, $name], new \RuntimeException('Duplicate entry'));
    };

    try {
        $fail('a@b.test', 'Zaccaria');
    } catch (QueryException $exception) {
        expect($exception->getMessage())->toContain('a@b.test');
        app(HandleRegistrationErrorAction::class)->execute($exception, new class extends XotBaseWidget
        {
        });
    }

    $text = json_encode($logged);
    expect($text)->toContain('QueryException')
        ->not->toContain('a@b.test')
        ->not->toContain('Zaccaria')
        ->not->toContain('127.0.0.1')
        ->not->toContain('user_agent');
})->group('GDPR-REGERR-INV-3');
