<?php

declare(strict_types=1);

namespace Modules\Gdpr\Filament\Resources\ProfileResource\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

class ProfileForm extends XotBaseResourceForm
{
    /**
     * @return array<int|string, Component>
     */
    public function getFormSchema(): array
    {
        return [
            'first_name' => TextInput::make('first_name')->maxLength(191)->default(null),
            'last_name' => TextInput::make('last_name')->maxLength(191)->default(null),
            'email' => TextInput::make('email')
                ->email()
                ->maxLength(191)
                ->default(null),
            'user_id' => TextInput::make('user_id')->maxLength(36)->default(null),
        ];
    }
}
