<?php

declare(strict_types=1);

namespace Modules\Gdpr\Actions\Registration;

use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Filament\Widgets\XotBaseWidget; // Use the base widget for type hinting
use Spatie\QueueableAction\QueueableAction;

/**
 * Registrazione fallita: scrive l'errore nel log e mostra alla persona solo un avviso generico.
 *
 * @see docs/contracts/handle-registration-error-action.md
 *
 * @contract docs/contracts/handle-registration-error-action.md
 */
class HandleRegistrationErrorAction
{
    use QueueableAction;

    public function execute(\Exception $e, XotBaseWidget $widget): void
    {
        // Niente messaggio ne' oggetto dell'eccezione (#1344): quello di una `QueryException` contiene l'SQL coi valori
        // legati, cioe' email e nome. Anche `getTraceAsString()` riporta i
        // primi caratteri degli argomenti. Classe, codice e percorso nel codice bastano a trovare il guasto.
        Log::error('Registration failed', [
            'exception_class' => $e::class,
            'code' => $e->getCode(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'frames' => $this->framesWithoutArguments($e),
        ]);

        $cast = app(SafeStringCastAction::class);

        Notification::make()
            ->title($cast->execute(\__('gdpr::register.error')))
            ->body($cast->execute(\__('gdpr::register.error_message')))
            ->danger()
            ->send();
    }

    /**
     * @return list<string>
     */
    private function framesWithoutArguments(\Exception $e): array
    {
        $frames = [];
        foreach (array_slice($e->getTrace(), 0, 15) as $frame) {
            $frames[] = ($frame['file'] ?? '[interno]').':'.($frame['line'] ?? 0).' '.($frame['class'] ?? '').($frame['type'] ?? '').$frame['function'];
        }

        return $frames;
    }
}
