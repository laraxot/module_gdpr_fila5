<?php

declare(strict_types=1);

namespace Modules\Gdpr\Filament\Resources\EventResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Modules\Gdpr\Models\Event;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class EventsTable extends XotBaseResourceTable
{
    /**
     * @return array<int|string, Column>
     *
     * @see Modules/Gdpr/docs/manuals/manuale-utente.md
     */
    public function getTableColumns(): array
    {
        /*
         * @return array<int|string, \Filament\Tables\Columns\Column>
         */
        return [
            'id' => IDColumn::make('id')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: true),
            // Il nome del trattamento passa dal consenso; gli identificativi restano disponibili dal selettore colonne.
            'consent.treatment.name' => TextColumn::make('consent.treatment.name')
                ->label(__('gdpr::events.fields.consent.treatment.name.label'))
                ->placeholder('—'),
            'treatment_id' => TextColumn::make('treatment_id')
                ->label(__('gdpr::events.fields.treatment_id.label'))
                ->searchable()
                ->toggleable(isToggledHiddenByDefault: true),
            'consent.id' => TextColumn::make('consent.id')
                ->label(__('gdpr::events.fields.consent_id.label'))
                ->searchable()
                ->toggleable(isToggledHiddenByDefault: true),
            'subject_id' => TextColumn::make('subject_id')
                ->label(__('gdpr::events.fields.subject_id.label'))
                ->searchable(),
            'action' => TextColumn::make('action')
                ->label(__('gdpr::events.fields.action.label'))
                ->searchable(),
            // `sortable()` e `toggleable()` arrivano da `Pages/ListEvents`, dove erano codice morto
            // (#297).
            //
            // Quella pagina aveva anche una colonna `ip`, e NON e' stata portata qui: la
            // minimizzazione dei dati documentata sopra e' una scelta, non una dimenticanza, e
            // l'indirizzo IP resta nel record e fuori dalla lista. Un travaso meccanico l'avrebbe
            // riesposto senza che nessuno lo decidesse.
            'created_at' => TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable(),
            'updated_at' => TextColumn::make('updated_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('gdpr::events.table.empty_heading'))
            ->emptyStateDescription(__('gdpr::events.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }

    /**
     * @return array<string, BaseFilter>
     */
    #[Override]
    public function getTableFilters(): array
    {
        return [
            'action' => SelectFilter::make('action')
                ->label(__('gdpr::events.filters.action.label'))
                ->options(static fn (): array => Event::query()->distinct()->whereNotNull('action')->orderBy('action')->pluck('action', 'action')->toArray())
                ->multiple(),
            'treatment_id' => SelectFilter::make('treatment_id')
                ->label(__('gdpr::events.filters.treatment_id.label'))
                ->options(static fn (): array => Event::query()->distinct()->whereNotNull('treatment_id')->orderBy('treatment_id')->pluck('treatment_id', 'treatment_id')->toArray())
                ->multiple(),
        ];
    }
}
