<?php

declare(strict_types=1);

namespace Modules\Gdpr\Filament\Pages;

use Filament\Forms\Components\TextInput;
<<<<<<< .merge_file_w0qpzf
=======
use Filament\Forms\Components\Toggle;
>>>>>>> .merge_file_bzt5Sj
use Modules\Gdpr\Datas\GdprConfigData;
use Modules\Xot\Filament\Pages\BaseSettingPage;

/**
 * Impostazioni di Gdpr: validità della scelta cookie e pagina policy.
 *
 * Il Garante (provv. 10.6.2021 n. 231) non ammette di riproporre il banner prima di 6 mesi:
 * il campo `consent_lifetime` non accetta meno di 180 giorni.
 *
 * @see GdprConfigData
 */
class SettingPage extends BaseSettingPage
{
    /**
<<<<<<< .merge_file_w0qpzf
     * @return array<string, TextInput>
=======
     * @return array<string, TextInput|Toggle>
>>>>>>> .merge_file_bzt5Sj
     */
    protected function getFormSchema(): array
    {
        return [
            'consent_lifetime' => TextInput::make('consent_lifetime')
                ->numeric()
                ->integer()
                ->minValue(180)
                ->required(),

<<<<<<< .merge_file_w0qpzf
=======
            'info_banner' => Toggle::make('info_banner'),

>>>>>>> .merge_file_bzt5Sj
            'policy_path' => TextInput::make('policy_path')
                ->required()
                ->prefix('/')
                ->maxLength(255),
        ];
    }
}
