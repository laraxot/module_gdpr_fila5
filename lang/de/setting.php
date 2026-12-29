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
        'registration_ask_name' => [
            'label' => 'Vor- und Nachnamen bei der Registrierung abfragen',
            'placeholder' => '',
            'helper_text' => 'Aus: Es werden nur E-Mail und Passwort abgefragt; Vor- und Nachname werden später im Profil ergänzt. Bis dahin wird der Teil der E-Mail-Adresse vor dem @ als Name angezeigt.',
            'tooltip' => '',
            'description' => '',
        ],
        'registration_confirm_password' => [
            'label' => 'Passwort wiederholen lassen',
            'placeholder' => '',
            'helper_text' => 'Aus: ein einziges Passwortfeld mit der Schaltfläche „Passwort anzeigen“.',
            'tooltip' => '',
            'description' => '',
        ],
        'registration_single_consent' => [
            'label' => 'Datenschutz und Nutzungsbedingungen in einem Kontrollkästchen',
            'placeholder' => '',
            'helper_text' => 'Ein Pflicht-Kontrollkästchen, das auf beide Dokumente verlinkt. Die beiden Zustimmungsnachweise werden trotzdem getrennt gespeichert. Die Marketing-Einwilligung bleibt separat, freiwillig und nicht vorausgewählt.',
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
