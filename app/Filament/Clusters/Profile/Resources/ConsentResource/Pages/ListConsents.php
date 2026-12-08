<?php

declare(strict_types=1);

namespace Modules\Gdpr\Filament\Clusters\Profile\Resources\ConsentResource\Pages;

use Modules\Gdpr\Filament\Clusters\Profile\Resources\ConsentResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;

class ListConsents extends XotBaseListRecords
{
    protected static string $resource = ConsentResource::class;

    /*
     * Qui NON si dichiarano gli hook di tabella: i quattro di `XotBaseListRecords`
     * (`getTableColumns`, `getTableActions`, `getTableFilters`, `getTableBulkActions`) sono
     * `final` dal 2026-12-02 e restituiscono `[]`. La tabella la costruisce
     * `XotBaseResource::table()` attraverso la classe `*Table` della Resource.
     *
     * Le colonne che stavano qui sono state portate in `Tables/ConsentsTable`, tradotte sui
     * campi che il modello ha davvero: tre delle sei puntavano a `is_accepted`,
     * `data_creazione` e `data_ultima_modifica`, che su `Consent` non esistono, e una a una
     * relazione `subject` che non c'e' (#297).
     */
}
