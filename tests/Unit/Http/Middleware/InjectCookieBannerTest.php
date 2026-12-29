<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Gdpr\Datas\GdprData;
use Modules\Gdpr\Http\Middleware\InjectCookieBanner;
use Modules\Gdpr\Tests\TestCase;

use function Safe\file_get_contents;

uses(TestCase::class);

/*
 * Il banner va prima degli script del layout: inserito dopo, arrivava a pagina gia' disegnata e la spingeva giu' (CLS 0,19).
 */
function cookieBannerPage(string $body): string
{
    GdprData::make()->cookie_banner_on = true;

    $response = app(InjectCookieBanner::class)->handle(
        Request::create('/it'),
        static fn (): Response => new Response('<html><body>'.$body.'</body></html>'),
    );
    expect($response)->toBeInstanceOf(Response::class);

    return $response instanceof Response ? (string) $response->getContent() : '';
}

test('the banner takes the place the layout reserves, before its scripts', function (): void {
    $html = cookieBannerPage('<main></main>'.InjectCookieBanner::PLACEHOLDER.'<script id="layout-script"></script>');

    expect(substr_count($html, 'id="cookie-banner-ready"'))->toBe(1)
        ->and(strpos($html, 'id="cookie-banner-ready"'))->toBeLessThan((int) strpos($html, 'id="layout-script"'));
});

test('a layout without the placeholder still gets the banner before the closing body', function (): void {
    $html = cookieBannerPage('<main></main><script id="layout-script"></script>');

    expect(substr_count($html, 'id="cookie-banner-ready"'))->toBe(1)
        ->and(strpos($html, 'id="cookie-banner-ready"'))->toBeGreaterThan((int) strpos($html, 'id="layout-script"'))
        ->and($html)->toEndWith('</body></html>');
});

test('the Zero layout reserves the place before its scripts', function (): void {
    $layout = file_get_contents(base_path('Themes/Zero/resources/views/components/layouts/main.blade.php'));

    expect($layout)->toContain(InjectCookieBanner::PLACEHOLDER)
        ->and(strpos($layout, InjectCookieBanner::PLACEHOLDER))->toBeLessThan((int) strpos($layout, "    @livewireScripts\n"));
});
