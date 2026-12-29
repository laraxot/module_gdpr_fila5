<?php

declare(strict_types=1);

namespace Modules\Gdpr\Filament\Resources\ConsentResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class ConsentsTable extends XotBaseResourceTable
{
    /**
     * @return array<string, Column>
     *
     * @see Modules/Gdpr/docs/manuals/manuale-utente.md
     */
    public function getTableColumns(): array
    {
        return [
            'id' => IDColumn::make('id')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: true),
            'treatment.name' => TextColumn::make('treatment.name')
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
                ->toggleable(),
            'updated_at' => TextColumn::make('updated_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    /**
     * @return array<string, BaseFilter>
     */
    public function getTableFilters(): array
    {
        return [
            'treatment' => SelectFilter::make('treatment')
                ->label(__('gdpr::consents.filters.treatment.label'))
                ->relationship('treatment', 'name')
                ->searchable()
                ->preload(),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('gdpr::consents.table.empty_heading'))
            ->emptyStateDescription(__('gdpr::consents.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }
}
