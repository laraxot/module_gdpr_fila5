<?php

declare(strict_types=1);

namespace Modules\Gdpr\Providers;

use Illuminate\Routing\Router;
<<<<<<< .merge_file_duSyiu
use Illuminate\Support\Arr;
use Illuminate\Translation\Translator;
use Modules\Gdpr\Datas\GdprData;
=======
use Illuminate\Support\Facades\View;
use Illuminate\Translation\Translator;
use Modules\Gdpr\Http\Middleware\InjectCookieBanner;
>>>>>>> .merge_file_ox585R
use Modules\Xot\Providers\XotBaseServiceProvider;
use Statikbe\CookieConsent\CookieConsentMiddleware;

use function Safe\glob;
use function Safe\realpath;

class GdprServiceProvider extends XotBaseServiceProvider
{
    public string $name = 'Gdpr';

    protected string $module_dir = __DIR__;

    protected string $module_ns = __NAMESPACE__;

    #[\Override]
    public function boot(): void
    {
        parent::boot();

<<<<<<< .merge_file_duSyiu
        $this->registerCookieConsentTranslations();
=======
        // cookie-consent namespace: not covered by XotBaseServiceProvider (loads only module nameLower).
        // Per le traduzioni vince l'ultimo namespace registrato e statikbe/laravel-cookie-consent registra il suo (solo en, es, fr, nl, oc) dopo
        // questo provider: a boot concluso il namespace del modulo (it, en, de, es) torna a prevalere. Senza, in /it il banner mostrava le chiavi.
        $cookieConsentLangPath = realpath(__DIR__.'/../../lang/cookie-consent');
        if ($cookieConsentLangPath && is_dir($cookieConsentLangPath)) {
            $this->app->booted(function () use ($cookieConsentLangPath): void {
                $this->loadTranslationsFrom($cookieConsentLangPath, 'cookie-consent');
                $translator = $this->app->make(Translator::class);
                foreach (['it', 'en', 'de', 'es'] as $locale) {
                    $file = $cookieConsentLangPath.'/'.$locale.'/texts.php';
                    if (is_file($file)) {
                        /** @var array<string, string> $lines */
                        $lines = require $file;
                        $translator->addLines(
                            array_combine(array_map(static fn (string $key): string => 'texts.'.$key, array_keys($lines)), array_values($lines)),
                            $locale,
                            'cookie-consent',
                        );
                    }
                }
            });
        }

        // La vista del banner e' del modulo (DCP-153): prependNamespace la fa prevalere su quella di statikbe/laravel-cookie-consent.
        $cookieViewPath = realpath(__DIR__.'/../../resources/views/cookie-consent');
        if ($cookieViewPath) {
            View::prependNamespace('cookie-consent', $cookieViewPath);
        }
>>>>>>> .merge_file_ox585R

        $router = app('router');
        $this->registerMyMiddleware($router);
    }

    /**
     * Testi del banner e dell'inventario cookie (namespace `cookie-consent`), in aggiunta a quelli del pacchetto.
     *
     * Un namespace di traduzione ha un solo percorso: il pacchetto statikbe registra il suo dopo il modulo, quindi
     * `loadTranslationsFrom()` qui veniva sovrascritto e chiavi come `texts.duration_days` (solo del modulo) uscivano
     * grezze nella pagina cookie. Ora, a applicazione avviata, si caricano i testi del pacchetto e si sovrappongono
     * quelli del modulo, lingua per lingua. Senza il pacchetto, il percorso del modulo resta l'unico.
     */
    private function registerCookieConsentTranslations(): void
    {
        if (! is_dir(__DIR__.'/../../lang/cookie-consent')) {
            return;
        }
        $path = realpath(__DIR__.'/../../lang/cookie-consent');

        $this->loadTranslationsFrom($path, 'cookie-consent');

        $this->app->booted(static function () use ($path): void {
            $translator = app('translator');
            if (! $translator instanceof Translator) {
                return;
            }
            foreach (glob($path.'/*/*.php') as $file) {
                if (! is_string($file)) {
                    continue;
                }
                $locale = basename(dirname($file));
                $group = basename($file, '.php');
                $lines = require $file;
                if (! is_array($lines)) {
                    continue;
                }
                $translator->load('cookie-consent', $group, $locale);
                $prefixed = [];
                foreach (Arr::dot($lines) as $key => $value) {
                    $prefixed[$group.'.'.$key] = $value;
                }
                $translator->addLines($prefixed, $locale, 'cookie-consent');
            }
        });
    }

    public function registerMyMiddleware(Router $router): void
    {
        $gdpr = GdprData::make();
        if ($gdpr->cookie_banner_on) {
            $router->pushMiddlewareToGroup('web', CookieConsentMiddleware::class);
        }
    }
}
