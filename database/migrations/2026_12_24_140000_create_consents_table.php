<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Gdpr\Models\Consent;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * Owner migration di Consent (`consents`).
 * Rinominata da 2024_01_01_000005 perche' Laravel la riesegua una volta (ADR Xot 0075: tableCreate no-op,
 * tableUpdate idempotente). Ha assorbito 2026_11_11_000001, 2026_11_12_000001, 2026_11_12_000002 e
 * 2026_11_18_000002 (colonne di revoca e metadati).
 *
 * `user_id` e' l'id utente, un UUID. Su un database nuovo restava `bigint`: `morphs('user')` lo creava intero e la
 * conversione a stringa, nello stesso Blueprint, controllava `hasColumn()` prima che la colonna esistesse. MySQL
 * troncava allora l'UUID alle cifre iniziali, e due utenti con lo stesso prefisso condividevano i consensi (#1312).
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = Consent::class;

    public function up(): void
    {
        // -- CREATE --
        $this->tableCreate(static function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('treatment_id')->nullable();
            $table->string('subject_id')->nullable();
            $table->nullableUuidMorphs('user');
        });

        // -- UPDATE --
        $this->tableUpdate(function (Blueprint $table): void {
            if (! $this->hasColumn('user_id')) {
                $table->nullableUuidMorphs('user');
            }
            // Le righe restano, ma un UUID gia' troncato a cifre non si ricompone qui: va ricostruito da `subject_id` (#1312).
            $this->convertUserIdToUuidIfLegacyBigint($table, preserveLegacyValues: true);

            if (! $this->hasColumn('type')) {
                $table->string('type')->nullable();
            }
            if (! $this->hasColumn('accepted_at')) {
                $table->timestamp('accepted_at')->nullable();
            }
            if (! $this->hasColumn('ip_address')) {
                $table->string('ip_address', 45)->nullable();
            }
            if (! $this->hasColumn('user_agent')) {
                $table->string('user_agent')->nullable();
            }
            if (! $this->hasColumn('metadata')) {
                $table->json('metadata')->nullable();
            }
            if (! $this->hasColumn('revoked_at')) {
                $table->timestamp('revoked_at')->nullable()->index();
            }
            if (! $this->hasColumn('revoked_ip_address')) {
                $table->string('revoked_ip_address', 45)->nullable();
            }
            $table->uuid('treatment_id')->nullable()->change();
            $table->string('subject_id')->nullable()->change();

            $this->updateTimestamps(table: $table, hasSoftDeletes: true);
        });
    }

    /**
     * Vuoto di proposito: quello ereditato elimina la tabella, e un rollback cancellerebbe la prova dei consensi.
     */
    public function down(): void
    {
    }
};
