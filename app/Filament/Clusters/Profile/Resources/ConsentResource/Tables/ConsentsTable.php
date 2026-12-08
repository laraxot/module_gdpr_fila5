<?php

declare(strict_types=1);

namespace Modules\Gdpr\Filament\Clusters\Profile\Resources\ConsentResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

/**
 * Tabella dei consensi dentro il cluster Profile.
 *
 * Qui c'era una colonna `name`, e il modello `Consent` non ha quel campo: la lista mostrava una
 * colonna sempre vuota. Al suo posto c'e' `treatment.name`, che e' il dato che identifica il
 * consenso e che usa anche la tabella dei consensi fuori dal cluster.
 *
 * Le altre colonne arrivano da `Pages/ListConsents`, dove erano codice morto: la pagina estende
 * `XotBaseListRecords`, i cui hook di tabella restituiscono `[]` di proposito
 * (#297). Tre delle sei scritte la' non sono state portate come
 * erano, perche' puntavano a campi che non esistono sul modello:
 * `is_accepted` (il dato reale e' la coppia `accepted_at`/`revoked_at`), `data_creazione`
 * (`created_at`) e `data_ultima_modifica` (`updated_at`). Anche `subject.name` non esisteva:
 * `Consent` non ha una relazione `subject`, solo la colonna `subject_id`.
 */
class ConsentsTable extends XotBaseResourceTable
{
    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'id' => IDColumn::make('id')->sortable(),
            'treatment.name' => TextColumn::make('treatment.name')
                ->label(__('gdpr::consents.fields.treatment.name.label'))
                ->searchable()
                ->sortable(),
            'subject_id' => TextColumn::make('subject_id')
                ->label(__('gdpr::consents.fields.subject_id.label'))
                ->searchable(),

            // `accepted_at` e `revoked_at` al posto di un `is_accepted` che non esiste: dicono
            // anche QUANDO, che per un registro dei consensi e' il dato che conta. Un consenso
            // attivo ha `accepted_at` valorizzato e `revoked_at` vuoto.
            'accepted_at' => TextColumn::make('accepted_at')
                ->label(__('gdpr::consents.fields.accepted_at.label'))
                ->dateTime()
                ->sortable()
                ->placeholder('—'),
            'revoked_at' => TextColumn::make('revoked_at')
                ->label(__('gdpr::consents.fields.revoked_at.label'))
                ->dateTime()
                ->sortable()
                ->placeholder('—'),

            'created_at' => TextColumn::make('created_at')
                ->label(__('gdpr::consents.fields.created_at.label'))
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
            'updated_at' => TextColumn::make('updated_at')
                ->label(__('gdpr::consents.fields.updated_at.label'))
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ];
    }
}
