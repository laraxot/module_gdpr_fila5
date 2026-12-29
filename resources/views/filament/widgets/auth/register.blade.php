{{--
  Vista di riserva del RegisterWidget: si usa quando il tema non ha `filament/widgets/auth/register.blade.php`.
  Un <form> vero: Invio da tastiera invia, i lettori di schermo lo annunciano come modulo.
  Etichette = `gdpr::register.fields.*.label`, le stesse di RegisterWidget::validationAttributes(): campo e messaggio d'errore dicono la stessa parola.
  Contratto condiviso con le viste dei temi: Modules/Gdpr/docs/register-widget-copy-ownership.md
  Campi secondo il tenant (RegisterWidget::getViewData, GdprConfigData::registration_*): Modules/Gdpr/docs/registration-short-form.md
--}}
@php
    $askName ??= true;
    $confirmPassword ??= true;
    $singleConsent ??= false;
    $passwordRules ??= [];
@endphp
<form wire:submit="submit" class="space-y-4" novalidate>
    @if($askName)
    {{-- Nome --}}
    <div>
        <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">
            {{ __('gdpr::register.fields.first_name.label') }}
        </label>
        <input
            wire:model="first_name"
            type="text"
            id="first_name"
            name="first_name"
            required
            minlength="2"
            maxlength="255"
            autocomplete="given-name"
            class="w-full min-h-[44px] px-3 py-2 bg-white border border-gray-500 rounded-md text-gray-900 focus:border-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-700"
            @error('first_name') aria-invalid="true" aria-describedby="first_name_error" @enderror
        >
        @error('first_name')
            <p id="first_name_error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">
            {{ __('gdpr::register.fields.last_name.label') }}
        </label>
        <input
            wire:model="last_name"
            type="text"
            id="last_name"
            name="last_name"
            required
            minlength="2"
            maxlength="255"
            autocomplete="family-name"
            class="w-full min-h-[44px] px-3 py-2 bg-white border border-gray-500 rounded-md text-gray-900 focus:border-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-700"
            @error('last_name') aria-invalid="true" aria-describedby="last_name_error" @enderror
        >
        @error('last_name')
            <p id="last_name_error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>
    @endif

    {{-- Email --}}
    <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
            {{ __('gdpr::register.fields.email.label') }}
        </label>
        <input
            wire:model="email"
            type="email"
            id="email"
            name="email"
            required
            maxlength="255"
            autocomplete="email"
            class="w-full min-h-[44px] px-3 py-2 bg-white border border-gray-500 rounded-md text-gray-900 focus:border-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-700"
            @error('email') aria-invalid="true" aria-describedby="email_error" @enderror
        >
        @error('email')
            <p id="email_error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    {{-- Password --}}
    <div>
        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
            {{ __('gdpr::register.fields.password.label') }}
        </label>
        <div class="relative">
            <input
                wire:model="password"
                type="{{ $show_password ? 'text' : 'password' }}"
                id="password"
                name="password"
                required
                autocomplete="new-password"
                class="w-full min-h-[44px] px-3 py-2 bg-white border border-gray-500 rounded-md text-gray-900 focus:border-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-700 pr-12"
                @error('password') aria-invalid="true" aria-describedby="password_error" @enderror
            >
            <button
                wire:click="$toggle('show_password')"
                type="button"
                class="absolute inset-y-0 right-0 inline-flex w-11 items-center justify-center rounded-lg text-gray-600 hover:text-gray-900 transition-colors"
                aria-label="{{ $show_password ? __('gdpr::register.form.hide_password') : __('gdpr::register.form.show_password') }}"
            >
                @if($show_password)
                    <x-filament::icon icon="heroicon-o-eye-slash" class="w-5 h-5" />
                @else
                    <x-filament::icon icon="heroicon-o-eye" class="w-5 h-5" />
                @endif
            </button>
        </div>
        @error('password')
            <p id="password_error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
        @if($passwordRules !== [])
            <div id="password_rules" class="mt-2 text-sm text-gray-700">
                <p>{{ __('gdpr::register.password_rules.title') }}</p>
                <ul class="mt-1 list-disc pl-5">
                    @foreach($passwordRules as $text)
                        <li>{{ $text }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    @if($confirmPassword)
    {{-- Confirm Password --}}
    <div>
        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">
            {{ __('gdpr::register.fields.password_confirmation.label') }}
        </label>
        <input
            wire:model="password_confirmation"
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            required
            autocomplete="new-password"
            class="w-full min-h-[44px] px-3 py-2 bg-white border border-gray-500 rounded-md text-gray-900 focus:border-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-700"
            @error('password_confirmation') aria-invalid="true" aria-describedby="password_confirmation_error" @enderror
        >
        @error('password_confirmation')
            <p id="password_confirmation_error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>
    @endif

    {{-- Consensi GDPR --}}
    <div class="space-y-3 pt-2 border-t border-gray-200">
        <div class="flex items-start gap-3">
            <input
                wire:model="privacy_accepted"
                type="checkbox"
                id="privacy_accepted"
                name="privacy_accepted"
                required
                @error('privacy_accepted') aria-invalid="true" aria-describedby="privacy_accepted_error" @enderror
                class="mt-1 w-6 h-6 text-primary-700 border-gray-500 rounded focus:ring-primary-700 focus:ring-2"
            >
            <label for="privacy_accepted" class="pt-1 text-sm text-gray-700">
                {{ __('gdpr::register.consents.'.($singleConsent ? 'single_label' : 'privacy_policy_label')) }}
                <a href="{{ \Mcamara\LaravelLocalization\Facades\LaravelLocalization::localizeUrl('/privacy') }}" target="_blank" rel="noopener" class="underline text-primary-700">{{ __('gdpr::register.consents.privacy_policy_link') }}<span class="sr-only"> ({{ __('gdpr::register.consents.opens_new_tab') }})</span></a>
            </label>
        </div>
        @error('privacy_accepted')
            <p id="privacy_accepted_error" class="text-sm text-red-700">{{ $message }}</p>
        @enderror

        @if($singleConsent)
            <p class="ml-7 text-sm">
                <a href="{{ \Mcamara\LaravelLocalization\Facades\LaravelLocalization::localizeUrl('/terms') }}" target="_blank" rel="noopener" class="underline text-primary-700">{{ __('gdpr::register.consents.terms_link') }}<span class="sr-only"> ({{ __('gdpr::register.consents.opens_new_tab') }})</span></a>
            </p>
        @else
        <div class="flex items-start gap-3">
            <input
                wire:model="terms_accepted"
                type="checkbox"
                id="terms_accepted"
                name="terms_accepted"
                required
                @error('terms_accepted') aria-invalid="true" aria-describedby="terms_accepted_error" @enderror
                class="mt-1 w-6 h-6 text-primary-700 border-gray-500 rounded focus:ring-primary-700 focus:ring-2"
            >
            <label for="terms_accepted" class="pt-1 text-sm text-gray-700">
                {{ __('gdpr::register.consents.terms_label') }}
                <a href="{{ \Mcamara\LaravelLocalization\Facades\LaravelLocalization::localizeUrl('/terms') }}" target="_blank" rel="noopener" class="underline text-primary-700">{{ __('gdpr::register.consents.terms_link') }}<span class="sr-only"> ({{ __('gdpr::register.consents.opens_new_tab') }})</span></a>
            </label>
        </div>
        @error('terms_accepted')
            <p id="terms_accepted_error" class="text-sm text-red-700">{{ $message }}</p>
        @enderror
        @endif

        <div class="flex items-start gap-3">
            <input
                wire:model="marketing_consent"
                type="checkbox"
                id="marketing_consent"
                name="marketing_consent"
                class="mt-1 w-6 h-6 text-primary-700 border-gray-500 rounded focus:ring-primary-700 focus:ring-2"
            >
            <label for="marketing_consent" class="pt-1 text-sm text-gray-700">
                {{ __('gdpr::register.consents.marketing_label') }}
            </label>
        </div>
    </div>

    {{-- Submit --}}
    <div class="pt-4">
        <button
            wire:loading.attr="disabled"
            type="submit"
            class="w-full py-3 px-6 bg-primary-700 hover:bg-primary-800 text-white font-semibold rounded-md focus:outline-none focus:ring-2 focus:ring-primary-700 focus:ring-offset-2 transition-all disabled:opacity-50 disabled:cursor-not-allowed"
        >
            {{ __('gdpr::register.form.submit') }}
        </button>
    </div>

    {{-- Error bag --}}
    @if ($errors->any())
        <div class="p-4 bg-red-50 border border-red-700 rounded-lg" role="alert">
            <ul class="space-y-1">
                @foreach ($errors->all() as $error)
                    <li class="text-sm text-red-700">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</form>
