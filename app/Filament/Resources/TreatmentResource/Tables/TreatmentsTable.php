<?php

declare(strict_types=1);

namespace Modules\Gdpr\Filament\Resources\TreatmentResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Modules\Gdpr\Models\Treatment;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class TreatmentsTable extends XotBaseResourceTable
{
    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        /*
         * @return array<int|string, \Filament\Tables\Columns\Column>
         */
        return [
            'name' => TextColumn::make('name')->searchable()->sortable()->wrap(),
            'active' => IconColumn::make('active')->boolean()->sortable(),
            'required' => IconColumn::make('required')->boolean()->sortable(),
            'documentVersion' => TextColumn::make('documentVersion')->searchable()->sortable(),
            'documentUrl' => TextColumn::make('documentUrl')->wrap()->url(fn (Treatment $record): ?string => filled($record->documentUrl) ? Str::sanitizeUrl((string) $record->documentUrl) : null)->openUrlInNewTab()->toggleable(isToggledHiddenByDefault: true),
            'weight' => TextColumn::make('weight')->numeric()->sortable(),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('gdpr::treatments.table.empty_heading'))
            ->emptyStateDescription(__('gdpr::treatments.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }

    /**
     * @return array<string, BaseFilter>
     */
    #[Override]
    public function getTableFilters(): array
    {
        return [
            'active' => TernaryFilter::make('active')
                ->label(__('gdpr::treatments.filters.active.label')),
            'required' => TernaryFilter::make('required')
                ->label(__('gdpr::treatments.filters.required.label')),
        ];
    }
}
