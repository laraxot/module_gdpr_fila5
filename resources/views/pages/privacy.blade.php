<?php

declare(strict_types=1);

use function Laravel\Folio\name;

// Pagina segnaposto dichiarata (D1/D7): il testo legale reale e' un atto esterno
// (titolare/DPO/legale), mai inventato. Senza questa pagina i link di footer e
// registrazione rispondevano 404; la registrazione resta sospesa (auth.registration_enabled).
name('privacy');
?>

<x-layouts.app :title="__('gdpr::legal_pages.privacy.title')" :description="__('gdpr::legal_pages.privacy.placeholder')">
    <article class="mx-auto max-w-3xl px-4 py-12">
        <h1 class="text-3xl font-bold text-gray-900">{{ __('gdpr::legal_pages.privacy.title') }}</h1>
        <p role="status" class="mt-4 text-gray-700">{{ __('gdpr::legal_pages.privacy.placeholder') }}</p>
        <p class="mt-4 text-gray-700">{{ __('gdpr::legal_pages.registration_suspended') }}</p>
        <p class="mt-8">
            <a class="inline-flex min-h-[44px] items-center font-semibold text-primary-800 underline underline-offset-4"
                href="{{ url('/'.app()->getLocale().'/cookie-policy') }}">{{ __('gdpr::legal_pages.cookie_policy_link') }}</a>
        </p>
    </article>
</x-layouts.app>
