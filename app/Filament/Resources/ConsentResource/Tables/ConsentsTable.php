<?php

declare(strict_types=1);

namespace Modules\Gdpr\Filament\Resources\ConsentResource\Tables;

use Filament\Tables\Columns\TextColumn;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;

/**
 * Tabella della lista consensi: trattamento, soggetto e date.
 *
 * Le colonne vivono qui e non nella list page: Xot costruisce la tabella dalla classe *Table.
 *
 * @see Modules/Gdpr/docs/manuals/manuale-utente.md
 */
class ConsentsTable extends XotBaseResourceTable
{
<<<<<<< .merge_file_4X1hZe
=======
    /**
     * @return array<int|string, Column>
     *
     * @see Modules/Gdpr/docs/manuals/manuale-utente.md
     */
>>>>>>> .merge_file_y9syLB
    public function getTableColumns(): array
    {
        /*
         * @return array<int|string, \Filament\Tables\Columns\Column>
         */
        return [
            'id' => IDColumn::make('id')->searchable()->sortable(),
<<<<<<< .merge_file_4X1hZe
            'created_at' => TextColumn::make('created_at')->dateTime(),
            'updated_at' => TextColumn::make('updated_at')->dateTime(),
=======
            TextColumn::make('treatment.name')
                ->label(__('gdpr::consents.fields.treatment.name.label'))
                ->searchable(),
            'subject_id' => TextColumn::make('subject_id')
                ->label(__('gdpr::consents.fields.subject_id.label'))
                ->searchable(),
            // `sortable()` e `toggleable()` arrivano da `Pages/ListConsents`, dove erano codice
            // morto: la pagina estende `XotBaseListRecords`, i cui hook restituiscono `[]` di
            // proposito (#297). Le etichette restano quelle di qui.
            'created_at' => TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
            'updated_at' => TextColumn::make('updated_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
>>>>>>> .merge_file_y9syLB
        ];
    }
}
