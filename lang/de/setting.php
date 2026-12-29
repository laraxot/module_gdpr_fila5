<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Einstellungen',
        'group' => 'Konfiguration',
        'icon' => 'heroicon-o-cog-6-tooth',
        'sort' => 99,
    ],
    'title' => 'Einstellungen',
    'fields' => [
        'consent_lifetime' => [
            'label' => 'Gültigkeit der Cookie-Auswahl (Tage)',
            'placeholder' => '180',
            'helper_text' => 'Vor Ablauf dieses Zeitraums wird das Banner nicht erneut angezeigt. Die italienische Aufsichtsbehörde erlaubt weniger als 6 Monate nicht: mindestens 180.',
            'tooltip' => '',
            'description' => '',
        ],
        'policy_path' => [
            'label' => 'Seite der Cookie-Richtlinie',
            'placeholder' => '/cookie-policy',
            'helper_text' => 'Pfad ohne Sprache (z. B. /cookie-policy): Das Sprachpräfix fügt die Website hinzu.',
            'tooltip' => '',
            'description' => '',
        ],
        'info_banner' => [
            'label' => 'Informationsleiste zu technischen Cookies',
            'placeholder' => '',
            'helper_text' => 'Mit nur technischen Cookies ist die Leiste nicht verpflichtend: Der Hinweis in der Cookie-Richtlinie genügt. Ist sie aus, öffnet sich die Website ohne Leiste. Mit Analyse- oder Marketing-Cookies erscheint die Einwilligungsleiste immer.',
            'tooltip' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'save' => [
            'label' => 'Speichern',
            'icon' => 'heroicon-o-check',
            'tooltip' => 'Speichern',
        ],
        'profile' => [
            'label' => 'Profil',
            'icon' => 'heroicon-o-user-circle',
            'tooltip' => 'Profil',
        ],
        'logout' => [
            'label' => 'Abmelden',
            'icon' => 'heroicon-o-arrow-left-on-rectangle',
            'tooltip' => 'Abmelden',
        ],
    ],
];
