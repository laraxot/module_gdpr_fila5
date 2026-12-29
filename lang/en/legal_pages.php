<?php

declare(strict_types=1);

/*
 * Placeholder legal pages (D1/D7, Marco 2026-12-25): the real privacy notice and
 * terms are an external act (controller/DPO/legal) and are never invented. Until
 * they exist, the page says so and public registration stays suspended.
 */
return [
    'privacy' => [
        'title' => 'Privacy notice',
        'footer_label' => 'Privacy',
        'placeholder' => 'Text in preparation: the definitive privacy notice must be approved by the data controller and is not published yet.',
    ],
    'terms' => [
        'title' => 'Terms of use',
        'footer_label' => 'Terms of use',
        'placeholder' => 'Text in preparation: the definitive terms of use must be approved by the service owner and are not published yet.',
    ],
    'registration_suspended' => 'Public registration stays suspended until the definitive legal texts are published.',
    'cookie_policy_link' => 'Cookie policy',
];
