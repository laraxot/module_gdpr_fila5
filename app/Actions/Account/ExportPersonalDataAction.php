<?php

declare(strict_types=1);

namespace Modules\Gdpr\Actions\Account;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Modules\Gdpr\Models\Consent;
use Modules\User\Actions\Auth\ConfirmCurrentPasswordAction;
use Modules\User\Models\BaseUser;
use Spatie\QueueableAction\QueueableAction;

/**
 * GDPR art. 15/20 — accesso e portabilita' dei propri dati (story 6217).
 *
 * Solo i dati dell'utente in sessione, solo dopo conferma della password attuale
 * (come la cancellazione art. 17) e con MFA gia' superata dalla rotta: una
 * sessione lasciata aperta non deve scaricare i dati di un altro.
 *
 * Allowlist esplicita di campi: password, token "ricordami", segreti 2FA e
 * token OAuth non escono mai, neppure se il modello li aggiunge in futuro.
 * Risposta JSON strutturata (formato leggibile da macchina, art. 20) con
 * `Cache-Control: no-store`: nessuna copia nella cache del dispositivo.
 */
class ExportPersonalDataAction
{
    use QueueableAction;

    /** @var list<string> */
    private const array ACCOUNT_FIELDS = [
        'id', 'name', 'first_name', 'last_name', 'email', 'lang', 'type', 'state',
        'is_active', 'email_verified_at', 'created_at', 'updated_at',
    ];

    /** @var list<string> */
    private const array CONSENT_FIELDS = [
        'id', 'type', 'treatment_id', 'accepted_at', 'revoked_at', 'created_at', 'updated_at',
    ];

    public function __invoke(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (! $user instanceof BaseUser) {
            abort(401);
        }

        app(ConfirmCurrentPasswordAction::class)->execute(
            $user,
            $request->string('current_password', '', true)->toString(),
            'current_password',
        );

        $payload = $this->execute($user);

        // Audit senza dati personali: solo chi e quando (art. 5.2, responsabilizzazione).
        Log::info('gdpr.export_personal_data', ['user_id' => (string) $user->id]);

        return response()
            ->json($payload)
            ->header('Content-Disposition', 'attachment; filename="dati-personali.json"')
            ->header('Cache-Control', 'no-store, private');
    }

    /**
     * @return array{exported_at: string, account: array<string, mixed>, roles: list<string>, consents: list<array<string, mixed>>}
     */
    public function execute(BaseUser $user): array
    {
        $account = [];
        foreach (self::ACCOUNT_FIELDS as $field) {
            $value = $user->getAttribute($field);
            $account[$field] = $value instanceof \DateTimeInterface ? $value->format(DATE_ATOM) : $value;
        }

        $consents = Consent::query()
            ->where('user_id', $user->id)
            ->where('user_type', $user->getMorphClass())
            ->orderBy('created_at')
            ->get()
            ->map(static function (Consent $consent): array {
                $row = [];
                foreach (self::CONSENT_FIELDS as $field) {
                    $value = $consent->getAttribute($field);
                    $row[$field] = $value instanceof \DateTimeInterface ? $value->format(DATE_ATOM) : $value;
                }

                return $row;
            })
            ->all();

        $roles = [];
        /** @var iterable<mixed> $names */
        $names = $user->getRoleNames();
        foreach ($names as $name) {
            if (is_string($name)) {
                $roles[] = $name;
            }
        }

        return [
            'exported_at' => now()->toIso8601String(),
            'account' => $account,
            'roles' => $roles,
            'consents' => array_values($consents),
        ];
    }
}
